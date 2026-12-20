<?php

namespace App\Notifications\Channels;

use App\Models\User;
use App\Notifications\EmailVerificationCode;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Symfony\Component\Mailer\Exception\TransportException;

class BrevoVerificationChannel
{
    public function send(User $user, EmailVerificationCode $notification): void
    {
        $key = config('services.brevo.key');
        $sender = config('mail.from.address');

        if (blank($key) || ! filter_var($sender, FILTER_VALIDATE_EMAIL)) {
            throw new TransportException('Brevo sender or API key missing.');
        }

        try {
            $response = Http::acceptJson()
                ->withHeaders(['api-key' => $key])
                ->withoutRedirecting()
                ->connectTimeout(3)
                ->timeout(6)
                ->post('https://api.brevo.com/v3/smtp/email', [
                    'sender' => ['email' => $sender, 'name' => config('mail.from.name')],
                    'to' => [['email' => $user->getEmailForVerification()]],
                    'subject' => 'Kode verifikasi PeduliKampus',
                    'textContent' => "Kode verifikasi PeduliKampus Anda adalah {$notification->code}.\n\nKode berlaku selama ".EmailVerificationCode::VALID_FOR_MINUTES.' menit. Jangan bagikan kode ini kepada siapa pun.',
                ]);
        } catch (ConnectionException) {
            throw new TransportException('Brevo connection failed.');
        }

        if (! $response->created() || blank($response->json('messageId'))) {
            throw new TransportException('Brevo did not confirm delivery.', $response->status());
        }
    }
}
