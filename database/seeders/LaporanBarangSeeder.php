<?php

namespace Database\Seeders;

use App\Models\LaporanBarang;
use Illuminate\Database\Seeder;

class LaporanBarangSeeder extends Seeder
{
    public function run(): void
    {
        LaporanBarang::factory()->count(5)->create();
    }
}
