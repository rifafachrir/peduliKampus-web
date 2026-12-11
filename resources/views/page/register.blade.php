<x-layout-autentication page='register' title='Register'>
    <div class="mt-5 space-y-4">
         <x-field id="register-name" label="Nama" icon="user"
                           placeholder="Masukkan nama Anda" autocomplete="name" />

        <x-field id="register-email" label="Email Kampus" type="email"
                           icon="mail" placeholder="nama@kampus.ac.id" autocomplete="email" />

        <x-field id="register-password" label="Kata Sandi" type="password"
                           icon="lock" placeholder="Masukkan kata sandi" autocomplete="new-password" />

        <x-field id="register-password-confirmation" label="Konfirmasi Kata Sandi" type="password"
                           icon="lock" placeholder="Masukkan konfirmasi kata sandi" autocomplete="new-password" />

        <x-button :href="url('/verify-email')">
            Masuk ke Portal
        </x-button>
    </div>
</x-layout-autentication>