<?php

namespace Database\Factories;

use App\Models\LaporanBarang;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<LaporanBarang>
 */
class LaporanBarangFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'nama_barang' => fake()->randomElement(['Tumbler hijau', 'Payung lipat', 'Kartu mahasiswa']),
            'lokasi_barang' => fake()->randomElement(['Perpustakaan Pusat', 'Kantin Pusat', 'Gedung A']),
            'deskripsi_barang' => 'Barang terakhir terlihat di sekitar pintu masuk.',
            'tanggal_kejadian' => today()->toDateString(),
        ];
    }
}
