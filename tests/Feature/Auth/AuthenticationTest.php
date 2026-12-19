<?php

use App\Models\User;
use App\Notifications\EmailVerificationCode;
use Illuminate\Support\Facades\Notification;

test('login screen can be rendered', function () {
    $response = $this->get('/login');

    $response->assertStatus(200);
});

test('users can authenticate using the login screen', function () {
    $user = User::factory()->create();
    Notification::fake();

    $response = $this->post('/login', [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $this->assertAuthenticated();
    $response->assertRedirectToRoute('home')->assertSessionHas('email_login_success', true);
    Notification::assertNothingSent();

    $this->get(route('home'))->assertOk()->assertSeeText('Login berhasil.')
        ->assertSee('setTimeout(() => visible = false, 5000)', false);
    $this->get(route('home'))->assertOk()->assertDontSeeText('Login berhasil.');
});

test('pengelola sees the login notification on the facility dashboard', function () {
    $user = User::factory()->create(['role' => 'pengelola']);

    $this->post('/login', [
        'email' => $user->email,
        'password' => 'password',
    ])->assertRedirectToRoute('pengelola.laporan.index')
        ->assertSessionHas('email_login_success', true);

    $this->get(route('pengelola.laporan.index'))->assertOk()->assertSeeText('Login berhasil.');
});

test('login sends a verification code and redirects unverified users to the verification page', function () {
    $user = User::factory()->unverified()->create();
    Notification::fake();

    $this->get(route('dashboard'))->assertRedirectToRoute('login');

    $this->post(route('login'), [
        'email' => $user->email,
        'password' => 'password',
    ])->assertRedirectToRoute('verification.notice')
        ->assertSessionHas('status', 'verification-code-sent')
        ->assertSessionMissing('email_login_success');

    $this->assertAuthenticatedAs($user);
    Notification::assertSentToOnce($user, EmailVerificationCode::class);

    $receiveCode = Notification::sent($user, EmailVerificationCode::class)->sole();
    $this->post(route('verification.verify'), ['code' => $receiveCode->code])
        ->assertRedirectToRoute('dashboard')
        ->assertSessionHas('email_login_success', true)
        ->assertSessionMissing('email_login_pending');
    expect($user->fresh()->hasVerifiedEmail())->toBeTrue();

    auth()->forgetGuards();

    $this->get(route('dashboard'))->assertOk()->assertSeeText('Login berhasil.');
});

test('users can not authenticate with invalid password', function () {
    $user = User::factory()->create();

    $this->post('/login', [
        'email' => $user->email,
        'password' => 'wrong-password',
    ])->assertSessionMissing('email_login_success');

    $this->assertGuest();
});

test('users can logout', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post('/logout');

    $this->assertGuest();
    $response->assertRedirect('/');

    $this->get('/')->assertOk()
        ->assertSeeText('Berhasil logout.')
        ->assertSee('setTimeout(() => visible = false, 5000)', false);
    $this->get('/')->assertOk()->assertDontSeeText('Berhasil logout.');
});
