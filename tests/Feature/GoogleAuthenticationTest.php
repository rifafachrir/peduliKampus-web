<?php

use App\Models\User;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as GoogleUser;

test('Google receives the HTTPS callback for the public login host', function () {
    config([
        'app.url' => 'https://kampus.test',
        'trustedproxy.proxies' => '*',
        'services.google.client_id' => 'test-client',
        'services.google.client_secret' => 'test-secret',
        'services.google.redirect' => '/auth/google/callback',
    ]);

    $response = $this->withHeader('X-Forwarded-Proto', 'https')
        ->get('http://kampus.test/auth/google')
        ->assertRedirect();

    parse_str(parse_url($response->headers->get('Location'), PHP_URL_QUERY), $query);
    expect($query['redirect_uri'])->toBe('https://kampus.test/auth/google/callback');
});

test('a verified Gmail account can register through Google', function () {
    Socialite::fake('google', GoogleUser::fake([
        'id' => 'google-new-user',
        'email' => 'new-user@gmail.com',
        'email_verified' => true,
    ]));

    $this->get('/auth/google/callback?code=fake-code')
        ->assertRedirect(route('home'))
        ->assertSessionHas('google_login_success', true);

    $user = User::query()->where('email', 'new-user@gmail.com')->sole();
    $this->assertAuthenticatedAs($user);
    expect($user->google_id)->toBe('google-new-user');
    expect($user->hasVerifiedEmail())->toBeTrue();

    $this->get(route('home'))->assertOk()->assertSeeText('Login berhasil dengan Google.')
        ->assertSee('setTimeout(() => visible = false, 5000)', false);
    $this->get(route('home'))->assertOk()->assertDontSeeText('Login berhasil dengan Google.');
});

test('an existing password is preserved when a verified workspace account signs in', function () {
    $user = User::factory()->unverified()->create(['email' => 'student@example.edu']);
    $password = $user->password;
    Socialite::fake('google', GoogleUser::fake([
        'id' => 'google-workspace-user',
        'email' => $user->email,
        'email_verified' => true,
        'hd' => 'example.edu',
    ]));

    $this->get(route('dashboard'))->assertRedirect(route('login'));

    $this->get('/auth/google/callback?code=fake-code')
        ->assertRedirect(route('home'))
        ->assertSessionHas('google_login_success', true)
        ->assertSessionMissing('url.intended');

    $this->assertAuthenticatedAs($user);
    $user->refresh();
    expect($user->password)->toBe($password);
    expect($user->google_id)->toBe('google-workspace-user');
    expect($user->hasVerifiedEmail())->toBeTrue();
});

test('Google sign-in rejects an email that Google cannot vouch for', function (string $email, bool $verified) {
    Socialite::fake('google', GoogleUser::fake([
        'email' => $email,
        'email_verified' => $verified,
    ]));

    $this->get('/auth/google/callback?code=fake-code')
        ->assertRedirect(route('login'))
        ->assertSessionHasErrors('google');

    $this->assertGuest();
    $this->assertDatabaseMissing('users', ['email' => $email]);
})->with([
    'unverified Gmail' => ['student@gmail.com', false],
    'unmanaged email' => ['student@example.edu', true],
]);

test('a different Google identity cannot sign in to an already linked account', function () {
    $user = User::factory()->create(['email' => 'linked@gmail.com', 'google_id' => 'original-google-id']);
    Socialite::fake('google', GoogleUser::fake([
        'id' => 'different-google-id',
        'email' => $user->email,
        'email_verified' => true,
    ]));

    $this->get('/auth/google/callback?code=fake-code')
        ->assertRedirect(route('login'))
        ->assertSessionHasErrors('google');

    $this->assertGuest();
    expect($user->fresh()->google_id)->toBe('original-google-id');
});

test('an invalid Google OAuth state returns to login', function () {
    config(['services.google' => [
        'client_id' => 'test-client',
        'client_secret' => 'test-secret',
        'redirect' => '/auth/google/callback',
    ]]);

    $this->withSession(['state' => 'original-state'])
        ->get('/auth/google/callback?code=fake-code&state=old-state')
        ->assertRedirect(route('login'))
        ->assertSessionHasErrors(['google' => 'Sesi login Google tidak valid. Klik Masuk dengan akun Google untuk memulai ulang.']);

    $this->assertGuest();
});

test('a cancelled Google OAuth request returns to login', function () {
    $this->get('/auth/google/callback?error=access_denied')
        ->assertRedirect(route('login'))
        ->assertSessionHasErrors('google')
        ->assertSessionMissing('google_login_success');

    $this->assertGuest();
});
