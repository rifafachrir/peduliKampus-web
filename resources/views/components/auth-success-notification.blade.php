@php
    $loginSuccess = session('google_login_success') || session('email_login_success');
    $message = match (true) {
        session('google_login_success') === true => 'Login berhasil dengan Google.',
        session('email_login_success') === true => 'Login berhasil.',
        session('logout_success') === true => 'Berhasil logout.',
        default => null,
    };
@endphp

@if ($message)
    <div x-data="{ visible: true }" x-show="visible"
        @if ($loginSuccess) x-init="setTimeout(() => visible = false, 5000)" @endif
        class="fixed inset-x-4 top-4 z-50 flex items-center justify-between gap-3 rounded-lg border border-emerald-200 bg-emerald-50 py-2 pl-4 pr-2 text-emerald-900 shadow-lg sm:left-auto sm:w-80">
        <p role="status" class="text-sm font-semibold">{{ $message }}</p>
        <button type="button" x-on:click="visible = false" aria-label="Tutup notifikasi"
            class="grid h-10 w-10 shrink-0 place-items-center rounded-md text-xl hover:bg-emerald-100">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
@endif
