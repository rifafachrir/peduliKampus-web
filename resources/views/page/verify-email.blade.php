<x-layout-autentication page='verify-email' title='Verifikasi Email'>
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
</x-layout-autentication>