<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AkunPengelolaSeeder extends Seeder
{
    public function run(): void
    {
     
        $user = User::firstOrNew(['email' => 'pengelola@kampus.test']);

        $user->forceFill([
            'name'              => 'zalisa',
            'password'          => Hash::make('pengelola123'), // ganti setelah login pertama
            'role'              => 'pengelola',
            'is_email_verified'  => true, 
        ])->save();
    }
}
