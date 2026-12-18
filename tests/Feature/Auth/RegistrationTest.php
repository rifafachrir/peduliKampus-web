<?php

use App\Models\User;
use App\Notifications\EmailVerificationCode;
use Illuminate\Support\Facades\Notification;

test('registration screen can be rendered', function () {
    $response = $this->get('/register');

    $response->assertStatus(200);
});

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
