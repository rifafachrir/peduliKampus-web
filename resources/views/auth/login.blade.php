<x-layout-autentication page='login' title='Login'>
    <p class="mt-1 text-sm leading-relaxed text-[#616861]">
        Gunakan email kampus terdaftar atau masuk cepat dengan akun Google.
    </p>

    <form method="POST" action="{{ route('login') }}" class="mt-5 space-y-4">
        @csrf
        <x-field id="login-email" name="email" :value="old('email')" required label="Email Kampus" type="email"
                           icon="mail" placeholder="nama@kampus.ac.id" autocomplete="username" />

        <x-field id="login-password" name="password" required label="Kata Sandi" type="password"
         icon="lock" placeholder="Masukkan kata sandi"
         autocomplete="current-password">
             <button type="button" disabled class="text-xs font-semibold text-[#014529]">
                Lupa kata sandi?
            </button>
        
            <x-slot:trailing>
                <button id="toggle-login-password"
                        type="button"
                        aria-controls="login-password"
                        aria-label="Tampilkan kata sandi"
                        class="grid size-11 shrink-0 place-items-center rounded
                               text-[#565e57] hover:text-[#014529]
                               focus-visible:outline-2 focus-visible:outline-[#014529]">
                    <svg data-icon-eye aria-hidden="true" class="size-5"
                         viewBox="0 0 24 24" fill="none" stroke="currentColor"
                         stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z" />
                        <circle cx="12" cy="12" r="3" />
                    </svg>
                
                    <svg data-icon-eye-off aria-hidden="true" class="hidden size-5"
                         viewBox="0 0 24 24" fill="none" stroke="currentColor"
                         stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 3l18 18M10.6 10.6a2 2 0 0 0 2.8 2.8" />
                        <path d="M9.9 5.2A10.7 10.7 0 0 1 12 5c6.5 0 10 7 10 7a18.8 18.8 0 0 1-3.2 4M6.2 6.2A19 19 0 0 0 2 12s3.5 7 10 7a10.3 10.3 0 0 0 5.3-1.5" />
                    </svg>
                </button>
            </x-slot:trailing>
        </x-field>

        <x-input-error :messages="$errors->get('email')" />
        <x-input-error :messages="$errors->get('password')" />

        <x-button submit>Masuk ke Portal</x-button>
    </form>
    
    <div class="ny-5 flex items-center gap-3 text-xs text-[#616861]">
         <span aria-hidden="true" class="h-px flex-1 bg-[#e2e5e0]"></span>
        atau
        <span aria-hidden="true" class="h-px flex-1 bg-[#e2e5e0]"></span>
    </div>

    <a href="{{ route('google.login') }}" class="flex min-h-11 w-full items-center justify-center gap-2 rounded
               border border-[#e2e5e0] px-3 py-2 text-sm font-semibold md:min-h-10">
        <x-icon name="google" />
        Masuk dengan akun Google
    </a>
    <x-input-error :messages="$errors->get('google')" class="mt-2" />

<script>
    const passwordInput = document.getElementById('login-password');
    const passwordToggle = document.getElementById('toggle-login-password');
    const eyeIcon = passwordToggle.querySelector('[data-icon-eye]');
    const eyeOffIcon = passwordToggle.querySelector('[data-icon-eye-off]');

    passwordToggle.addEventListener('click', () => {
        const isVisible = passwordInput.type === 'password';

        passwordInput.type = isVisible ? 'text' : 'password';
        eyeIcon.classList.toggle('hidden', isVisible);
        eyeOffIcon.classList.toggle('hidden', !isVisible);

        passwordToggle.setAttribute(
            'aria-label',
            isVisible ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'
        );
    });
</script>

</x-layout-autentication>
