<?php

namespace Database\Seeders;

use App\Models\LaporanBarang;
use App\Models\ResponBarang;
use Illuminate\Database\Seeder;

class ResponBarangSeeder extends Seeder
{
    public function run(): void
    {
        ResponBarang::factory()->count(2)->for(LaporanBarang::factory())->create();
    }
}
