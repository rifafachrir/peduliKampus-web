<x-layout-autentication page='login' title='Login'>
    <p class="mt-1 text-sm leading-relaxed text-[#616861]">
        Gunakan email kampus terdaftar atau masuk cepat dengan akun Google.
    </p>

    <div class="mt-5 space-y-4">
        <x-field id="login-email" label="Email Kampus" type="email"
                           icon="mail" placeholder="nama@kampus.ac.id" autocomplete="username" />

        <x-field id="login-password" label="Kata Sandi" type="password"
                           icon="lock" placeholder="Masukkan kata sandi" autocomplete="current-password">
            <button type="button" disabled class="text-xs font-semibold text-[#014529]">Lupa kata sandi?</button>
        </x-field>

        <x-button>Masuk ke Portal</x-button>
    </div>
    
    <div class="ny-5 flex items-center gap-3 text-xs text-[#616861]">
         <span aria-hidden="true" class="h-px flex-1 bg-[#e2e5e0]"></span>
        atau
        <span aria-hidden="true" class="h-px flex-1 bg-[#e2e5e0]"></span>
    </div>

    <button type="button" disabled
    class="flex min-h-11 w-full items-center justify-center gap-2 rounded
               border border-[#e2e5e0] px-3 py-2 text-sm font-semibold md:min-h-10">
    <x-icon name="Google"> Masuk dengan akun Google</x-icon>
</button>
</x-layout-autentication>