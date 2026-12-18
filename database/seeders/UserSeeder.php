<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;


class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')->insert([
            'name'=>'Sarpras',
            'email'=> 'sarpras@gmail.com',
            'is_email_verified'=> true,
            'password'=> Hash::make('sarpras123'),
            'role'=>'pengelola',
            'email_verified_at'=>now()
        ]);
    }
}
