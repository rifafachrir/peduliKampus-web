<?php

use App\Models\User;
use App\Notifications\EmailVerificationCode;
use Illuminate\Auth\Events\Verified;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Notification;

test('email verification screen can be rendered', function () {
    $user = User::factory()->unverified()->create();

    $response = $this->actingAs($user)->get('/verify-email');

    $response->assertStatus(200);
});

test('email can be verified', function () {
    $user = User::factory()->unverified()->create();

    Event::fake([Verified::class]);
    Notification::fake();

    $this->actingAs($user)->from(route('verification.notice'))->post(route('verification.send'))
        ->assertRedirectToRoute('verification.notice');
    $notification = Notification::sent($user, EmailVerificationCode::class)->sole();

    $response = $this->post(route('verification.verify'), ['code' => $notification->code]);

    Event::assertDispatched(Verified::class);
    expect($user->fresh()->hasVerifiedEmail())->toBeTrue();
    $response->assertRedirect(route('home', absolute: false).'?verified=1');
});

test('email is not verified with an incorrect code', function () {
    $user = User::factory()->unverified()->create();
    Notification::fake();

    $this->actingAs($user)->from(route('verification.notice'))->post(route('verification.send'));
    $notification = Notification::sent($user, EmailVerificationCode::class)->sole();
    $wrongCode = $notification->code === '123456' ? '654321' : '123456';

    $this->post(route('verification.verify'), ['code' => $wrongCode])
        ->assertRedirectToRoute('verification.notice')
        ->assertSessionHasErrors('code');

    expect($user->fresh()->hasVerifiedEmail())->toBeFalse();
});
