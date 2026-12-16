<x-layout-autentication page='register' title='Register'>
    <div class="mt-5 space-y-4">
<form method="POST" action="{{ route('register') }}" class="mt-5 space-y-4">
        @csrf
         <x-field id="register-name" label="Nama" icon="user" name="name" 
                           :value="old('name')" required placeholder="Masukkan nama Anda" autocomplete="name" />

        <x-field id="register-email" name="email" :value="old('email')" required label="Email Kampus" type="email"
                           icon="mail" placeholder="nama@kampus.ac.id" autocomplete="email" />

        <x-field id="register-password" name="password" autocomplete="new-password" required label="Kata Sandi" type="password"
                           icon="lock" placeholder="Masukkan kata sandi"> 
            <x-slot:trailing>
                <button id="toggle-register-password"
                        type="button"
                        aria-controls="register-password"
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

        <x-field id="register-password-confirmation" name="password_confirmation" autocomplete="new-password" required label="Konfirmasi Kata Sandi" type="password"
                           icon="lock" placeholder="Masukkan konfirmasi kata sandi"> 
            <x-slot:trailing>
                <button id="toggle-password-confirmation"
                        type="button"
                        aria-controls="register-password-confirmation"
                        aria-label="Tampilkan kata sandi"
                        class="grid size-11 shrink-0 place-items-center rounded
                               text-[#565e57] hover:text-[#014529]
                               focus-visible:outline-2 focus-visible:outline-[#014529]">

                </button>
            </x-slot:trailing>
        </x-field>

        <x-input-error :messages="$errors->get('name')" />
        <x-input-error :messages="$errors->get('email')" />
        <x-input-error :messages="$errors->get('password')" />

        <x-button submit>Daftar Akun</x-button>
    </form>
    </div>
    

    <script>
    const passwordInput = document.getElementById('register-password');
    const passwordToggle = document.getElementById('toggle-register-password');
    const confirmationPasswordInput = document.getElementById('register-password-confirmation')
    const confirmationPasswordToggle = document.getElementById('toggle-password-confirmation')
    const eyeIcon = passwordToggle.querySelector('[data-icon-eye]');
    const eyeOffIcon = passwordToggle.querySelector('[data-icon-eye-off]');

    passwordToggle.addEventListener('click', () => {
        const isVisible = passwordInput.type === 'password';

        passwordInput.type = isVisible ? 'text' : 'password';
        confirmationPasswordInput.type = isVisible ? 'text' : 'password';
        eyeIcon.classList.toggle('hidden', isVisible);
        eyeOffIcon.classList.toggle('hidden', !isVisible);

        passwordToggle.setAttribute(
            'aria-label',
            isVisible ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'
        );
        confirmationPasswordToggle.setAttribute(
            'aria-label',
            isVisible ? 'sembunyikan kata sandi' : 'Tampilkan kata sandi'
        )
    });

    // confirmationPasswordToggle.addEventListener('click', () => {
    //     const is Visible = confirmationPasswordInput.type === 'password';
        
    //     confirmationPasswordInput.type= isVisible ? 'text':'password';

        
    // })
</script>
</x-layout-autentication>