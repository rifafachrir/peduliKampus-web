<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\InvalidStateException;
use Symfony\Component\HttpFoundation\RedirectResponse as OAuthRedirectResponse;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        $user = $request->user();

        if (! $user->hasVerifiedEmail()) {
            $user->sendEmailVerificationNotification();

            $request->session()->put('email_login_pending', true);

            return redirect()->route('verification.notice')->with('status', 'verification-code-sent');
        }

        $request->session()->flash('email_login_success', true);

        if ($user->role === 'pengelola') {
            return redirect()->route('pengelola.laporan.index');
        }

        return redirect()->intended(route('home', absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('home')->with('logout_success', true);
    }

    public function redirectGoogle(): OAuthRedirectResponse
    {
        return Socialite::driver('google')->redirect();
    }

    public function callback(Request $request): RedirectResponse
    {
        if (! $request->filled('code')) {
            return redirect()->route('login')->withErrors(['google' => 'Login dengan Google dibatalkan. Silakan coba lagi.']);
        }

        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (InvalidStateException) {
            return redirect()->route('login')->withErrors(['google' => 'Sesi login Google tidak valid. Klik Masuk dengan akun Google untuk memulai ulang.']);
        }

        $email = Str::lower((string) $googleUser->getEmail());
        $googleId = (string) $googleUser->getId();
        $googleProfile = $googleUser->getRaw();
        $googleManagesEmail = Str::endsWith($email, '@gmail.com') || filled($googleProfile['hd'] ?? null);

        if ($googleId === '' || $email === '' || ($googleProfile['email_verified'] ?? false) !== true || ! $googleManagesEmail) {
            return redirect()->route('login')->withErrors(['google' => 'Gunakan akun Gmail atau Google Workspace dengan email terverifikasi.']);
        }

        $user = User::firstOrNew(['email' => $email]);

        if ($user->google_id !== null && $user->google_id !== $googleId) {
            return redirect()->route('login')->withErrors(['google' => 'Alamat email ini sudah terhubung ke akun Google lain.']);
        }

        if (! $user->exists) {
            $user->name = $googleUser->getName() ?: $email;
            $user->password = Str::random(32);
        }

        $user->google_id = $googleId;
        $user->is_email_verified = true;
        $user->email_verified_at ??= now();
        $user->clearEmailVerificationCode();
        $user->save();

        Auth::login($user);

        $request->session()->forget('url.intended');

        return redirect()->route('home')->with('google_login_success', true);
    }
}
