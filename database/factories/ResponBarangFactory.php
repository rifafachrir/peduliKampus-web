<?php

namespace Database\Factories;

use App\Models\LaporanBarang;
use App\Models\ResponBarang;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ResponBarang>
 */
class ResponBarangFactory extends Factory
{
    public function definition(): array
    {
        return [
            'laporan_barang_id' => LaporanBarang::factory(),
            'user_id' => User::factory(),
            'respons_barang' => 'Coba tanyakan ke petugas jaga di pintu masuk.',
            'nama_barang' => fn (array $attributes): string => LaporanBarang::findOrFail($attributes['laporan_barang_id'])->nama_barang,
            'tanggal_respons' => today()->toDateString(),
        ];
    }
}
