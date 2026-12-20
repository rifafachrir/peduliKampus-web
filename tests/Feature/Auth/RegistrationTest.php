<?php

use App\Models\User;
use App\Notifications\EmailVerificationCode;
use Illuminate\Support\Facades\Notification;

test('registration screen can be rendered', function () {
    $response = $this->get('/register');

    $response->assertStatus(200);
});

test('authentication forms keep HTTPS behind a trusted proxy', function (string $path) {
    config(['trustedproxy.proxies' => '*']);

    $this->withHeaders(['X-Forwarded-Proto' => 'https', 'X-Forwarded-Host' => 'other.test'])
        ->get('http://kampus.test/'.$path)
        ->assertOk()
        ->assertSee('action="https://kampus.test/'.$path.'"', false);
})->with(['register', 'login']);

test('registration sends a code and redirects to email verification', function () {
    Notification::fake();

    $response = $this->post('/register', [
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $user = User::where('email', 'test@example.com')->sole();
    $this->assertAuthenticatedAs($user);
    $response->assertRedirectToRoute('verification.notice')
        ->assertSessionHas('status', 'verification-code-sent');

    Notification::assertSentToOnce($user, EmailVerificationCode::class);
    expect($user->hasVerifiedEmail())->toBeFalse();
});
