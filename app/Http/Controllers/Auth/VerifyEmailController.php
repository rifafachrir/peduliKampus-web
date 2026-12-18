<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class VerifyEmailController extends Controller
{
    /**
     * Mark the authenticated user's email address as verified.
     */
    public function __invoke(Request $request): RedirectResponse
    {
        if (! $request->user()->hasVerifiedEmail()) {
            $validator = Validator::make($request->only('code'), [
                'code' => ['required', 'string', 'regex:/\A[0-9]{6}\z/'],
            ], [
                'code.required' => 'Masukkan kode verifikasi.',
                'code.string' => 'Kode verifikasi harus terdiri dari 6 digit.',
                'code.regex' => 'Kode verifikasi harus terdiri dari 6 digit',
            ]);

            if ($validator->fails()) {
                return redirect()->route('verification.notice')->withErrors($validator);
            }

            if (! $request->user()->verifyEmailCode($validator->validated()['code'])) {
                return redirect()->route('verification.notice')
                    ->withErrors(['code' => 'Kode verifikasi salah atau sudah kedaluwarsa. Gunakan kode terbaru atau klik Kirim Ulang Kode.']);
            }
        }

        if ($request->session()->pull('email_login_pending')) {
            $request->session()->flash('email_login_success', true);
        }

        return redirect()->intended(route('home', absolute: false).'?verified=1');
    }
}
