<?php

namespace Database\Factories;

use App\Models\Notifikasi;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Notifikasi>
 */
class NotifikasiFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'judul_notifikasi' => fake()->sentence(4),
            'jenis_notifikasi' => Notifikasi::JENIS_LOST_FOUND,
            'deskripsi_notifikasi' => fake()->sentence(),
            'link' => route('lostFound', absolute: false),
        ];
    }
}
