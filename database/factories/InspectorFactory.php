<?php

namespace Database\Factories;

use App\Models\Inspector;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Inspector>
 */
class InspectorFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nama' => fake()->name(),
            'kota' => fake()->randomElement(['Bandung', 'Cimahi', 'Jakarta']),
            'spesialis' => 'motor & mobil',
            'pengalaman_tahun' => fake()->numberBetween(1, 12),
            'tarif_motor' => 150000,
            'tarif_mobil' => 250000,
            'rating' => fake()->randomFloat(1, 4, 5),
            'jumlah_inspeksi' => fake()->numberBetween(10, 300),
            'kontak' => '0812' . fake()->numerify('########'),
            'bio' => 'Cek mesin, rangka, kelistrikan, dan dokumen kendaraan.',
            'status' => Inspector::STATUS_AVAILABLE,
        ];
    }

    public function status(string $status): static
    {
        return $this->state(fn () => ['status' => $status]);
    }
}
