<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Notifications\EmailVerificationCode;
use Database\Factories\UserFactory;
use Illuminate\Auth\Events\Verified;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

#[Fillable(['name', 'email', 'password', 'role', 'is_email_verified'])]
#[Hidden(['password', 'remember_token', 'email_verification_code_hash', 'email_verification_code_expires_at'])]
class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public function laporanBarang(): HasMany
    {
        return $this->hasMany(LaporanBarang::class);
    }

    public function responsBarang(): HasMany
    {
        return $this->hasMany(ResponBarang::class);
    }

    public function notifikasi(): BelongsToMany
    {
        return $this->belongsToMany(Notifikasi::class, 'notifikasi_user', 'user_id', 'notifikasi_id')->withPivot('status');
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_email_verified' => 'boolean',
            'email_verification_code_expires_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function sendEmailVerificationNotification(): void
    {
        $delivery = $this->getConnection()->transaction(function (): ?array {
            $user = $this->newQuery()->lockForUpdate()->findOrFail($this->getKey());

            if ($user->hasVerifiedEmail()) {
                return null;
            }

            do {
                $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
                $hash = $user->emailVerificationCodeHash($code);
            } while ($hash === $user->email_verification_code_hash);

            $previousCode = $user->only(['email_verification_code_hash', 'email_verification_code_expires_at']);
            $saved = $user->forceFill([
                'email_verification_code_hash' => $hash,
                'email_verification_code_expires_at' => now()->addMinutes(EmailVerificationCode::VALID_FOR_MINUTES),
            ])->save();

            return $saved ? [$user, $code, $previousCode] : null;

        });

        if ($delivery !== null) {
            [$user, $code, $previousCode] = $delivery;

            try {
                $user->notify(new EmailVerificationCode($code));
            } catch (TransportExceptionInterface $exception) {
                $user->newQuery()->whereKey($user->getKey())
                    ->where('email_verification_code_hash', $user->email_verification_code_hash)
                    ->update($previousCode);

                Log::warning('Pengiriman kode verifikasi gagal.', [
                    'channel' => config('mail.verification'),
                    'status' => $exception->getCode(),
                ]);

                throw ValidationException::withMessages([
                    'code' => 'Kode baru gagal dikirim. Gunakan kode sebelumnya jika masih berlaku atau pilih Kirim Ulang Kode dalam satu menit.',
                ])->redirectTo(route('verification.notice'));
            }
        }
    }

    public function verifyEmailCode(string $code): bool
    {
        $verifiedUser = $this->getConnection()->transaction(function () use ($code): ?self {
            $user = $this->newQuery()->lockForUpdate()->findOrFail($this->getKey());

            if ($user->hasVerifiedEmail() ||
                $user->email_verification_code_hash === null
                || $user->email_verification_code_expires_at === null
                || $user->email_verification_code_expires_at->lte(now())
                || ! hash_equals($user->email_verification_code_hash, $user->emailVerificationCodeHash($code))
            ) {
                return null;
            }

            $user->clearEmailVerificationCode();

            return $user->markEmailAsVerified() ? $user : null;
        });
        if ($verifiedUser == null) {
            return $this->refresh()->hasVerifiedEmail();
        }

        event(new Verified($verifiedUser));

        return true;
    }

    public function clearEmailVerificationCode(): void
    {
        $this->email_verification_code_hash = null;
        $this->email_verification_code_expires_at = null;
    }

    private function emailVerificationCodeHash(string $code): string
    {
        return hash_hmac('sha256', "email-verification:{$this->getKey()}:{$this->email}:{$code}", (string) config('app.key'));
    }
}
