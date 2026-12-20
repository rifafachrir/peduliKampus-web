<?php

namespace App\Notifications;

use App\Notifications\Channels\BrevoVerificationChannel;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class EmailVerificationCode extends Notification
{
    use Queueable;

    public const int VALID_FOR_MINUTES = 10;

    /**
     * Create a new notification instance.
     */
    public function __construct(public readonly string $code)
    {
        //
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return [config('mail.verification') === 'brevo' ? BrevoVerificationChannel::class : 'mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Kode Verifikasi Email KampusCare')
            ->greeting('Verifikasi email anda')
            ->line("Kode Verfikasi Anda adalah **{$this->code}**.")
            ->line('Masukkan kode tersebut di halaman vefikasi email. Kode berlaku salama '.self::VALID_FOR_MINUTES.'menit.');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
