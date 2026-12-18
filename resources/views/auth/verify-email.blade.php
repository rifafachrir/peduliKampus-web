{{-- <x-layout-autentication page='verify-email' title='Verifikasi Email'>
    <p class="mt-1 text-sm leading-relaxed text-[#616861]">
        Masukkan kode verifikasi dari email Anda
    </p>

    <div class="mt-5 space-y-4">
        <x-field id="verification-code" label="Kode Verifikasi" icon="lock"
                           placeholder="Masukkan kode verifikasi" inputmode="numeric" autocomplete="off">
            <button type="button" disabled class="text-xs font-semibold text-[#014529]">Kirim Ulang</button>
        </x-field>

        <x-button>Verifikasi</x-button>
    </div>
</x-layout-autentication> --}}

<x-layout-autentication page="verify-email" title="Verifikasi Email">
    <p class="mt-1 text-sm leading-relaxed text-[#616861]">
        Masukkan kode verifikasi 6 digit yang dikirim ke
        <strong>{{ auth()->user()->email }}</strong>.
    </p>

    @if (session('status') === 'verification-code-sent')
        <p role="status" class="mt-3 text-sm font-semibold text-[#014529]">
            Kode verifikasi baru sudah dikirim.
        </p>
    @endif
    <form method="POST" action="{{ route('verification.verify') }}" class="mt-5 space-y-4">
        @csrf
         <x-field id="verification-code" name="code" label="Kode Verifikasi"
                 icon="lock" placeholder="Masukkan 6 digit"
                 inputmode="numeric" autocomplete="one-time-code"
                 pattern="[0-9]{6}" maxlength="6" required />

        <x-input-error :messages="$errors->get('code')" />
        
        <x-button submit>Verifikasi</x-button>

    </form>

    <form method="POST" action="{{ route('verification.send') }}" class="mt-3">
        @csrf
        <button type="submit" class="text-sm font-semibold text-[#014529] underline">
            Kirim Ulang Kode
        </button>
    </form>

    <div x-data class="mt-3">
        <form action="POST" action="{{ route('logout') }}">
            @csrf
            <button type="button" autofocus x-on:click="$refs.popupLogout.close()" aria-haspopup="dialog" aria-controls="popup-konfirmasi-logout"
            x-on:click="$refs.popupLogout.showModal()" class="text-sm font-semibold text-[#014529] underline">
            Keluar</button>
        </form>
        <x-konfirmasi-logout />
    </div>
</x-layout-autentication>
