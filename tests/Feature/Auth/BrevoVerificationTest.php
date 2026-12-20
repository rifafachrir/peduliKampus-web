<?php

use App\Models\User;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;

beforeEach(function () {
    config([
        'mail.verification' => 'brevo',
        'mail.from.address' => 'noreply@example.com',
        'services.brevo.key' => 'test-key',
    ]);
    Http::preventStrayRequests();
});

test('registration sends a usable code over HTTPS and a failed resend preserves it', function () {
    Http::fakeSequence()
        ->push(['messageId' => 'accepted'], 201)
        ->push(['message' => 'quota exceeded'], 429);

    $this->post('/register', [
        'name' => 'Student',
        'email' => 'student@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ])->assertRedirectToRoute('verification.notice')->assertSessionHas('status', 'verification-code-sent');

    Http::assertSent(fn (Request $request): bool => $request->url() === 'https://api.brevo.com/v3/smtp/email'
        && $request->hasHeader('api-key', 'test-key')
        && $request['sender']['email'] === 'noreply@example.com'
        && $request['to'] === [['email' => 'student@example.com']]);
    preg_match('/\b\d{6}\b/', Http::recorded()->first()[0]['textContent'], $matches);

    $this->post(route('verification.send'))->assertRedirectToRoute('verification.notice')
        ->assertSessionHasErrors('code')->assertSessionMissing('status');
    $this->withCookie(session()->getName(), session()->getId())->get(route('verification.notice'))->assertSeeText('Kode baru gagal dikirim.');
    $this->post(route('verification.verify'), ['code' => $matches[0]])->assertRedirect();
    expect(User::sole()->hasVerifiedEmail())->toBeTrue();
});

test('a connection failure during login keeps the account unverified and allows retry', function () {
    Http::fake(['*' => Http::failedConnection()]);
    $user = User::factory()->unverified()->create();

    $this->post('/login', ['email' => $user->email, 'password' => 'password'])
        ->assertRedirectToRoute('verification.notice')->assertSessionHasErrors('code')
        ->assertSessionHas('email_login_pending', true)->assertSessionMissing('status');

    $this->assertAuthenticatedAs($user);
    expect($user->refresh()->hasVerifiedEmail())->toBeFalse()
        ->and($user->email_verification_code_hash)->toBeNull();
});

test('registration without a Brevo key offers retry without claiming success', function () {
    config(['services.brevo.key' => null]);
    Http::fake();

    $this->post('/register', [
        'name' => 'Student',
        'email' => 'student@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ])->assertRedirectToRoute('verification.notice')->assertSessionHasErrors('code')
        ->assertSessionMissing('status');

    Http::assertNothingSent();
    $this->assertAuthenticatedAs(User::sole());
    expect(User::sole()->hasVerifiedEmail())->toBeFalse();
});
