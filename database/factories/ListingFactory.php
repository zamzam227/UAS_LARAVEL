<?php

namespace Database\Factories;

use App\Models\Listing;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Listing>
 */
class ListingFactory extends Factory
{
    public function definition(): array
    {
        $jenis = fake()->randomElement(['motor', 'mobil']);

        return [
            'user_id' => User::factory()->seller(),
            'judul' => fake()->randomElement(['Honda Beat', 'Yamaha NMAX', 'Toyota Avanza', 'Daihatsu Ayla']),
            'jenis' => $jenis,
            'tahun' => fake()->numberBetween(2015, 2024),
            'harga' => $jenis === 'motor' ? fake()->numberBetween(8, 40) * 1_000_000 : fake()->numberBetween(70, 200) * 1_000_000,
            'kota' => fake()->randomElement(['Bandung', 'Cimahi', 'Jakarta', 'Garut']),
            'deskripsi' => 'Kondisi terawat, surat lengkap, siap pakai.',
            'status' => Listing::STATUS_ACTIVE,
            'views' => 0,
        ];
    }

    public function review(): static
    {
        return $this->state(fn () => ['status' => Listing::STATUS_REVIEW]);
    }

    public function sold(): static
    {
        return $this->state(fn () => ['status' => Listing::STATUS_SOLD, 'sold_at' => now()]);
    }
}
