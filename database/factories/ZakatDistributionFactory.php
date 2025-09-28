<?php

namespace Database\Factories;

use App\Models\Mustahik;
use App\Models\Ustadz;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ZakatDistribution>
 */
class ZakatDistributionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $mustahik = Mustahik::inRandomOrder()->first();
        $amil = Ustadz::inRandomOrder()->first();
        $verifikator = Ustadz::inRandomOrder()->first();

        return [
            'kode_distribusi' => 'ZD' . $this->faker->unique()->numberBetween(1000000, 9999999),
            'mustahik_id' => $mustahik?->id ?? Mustahik::factory(),
            'amil_id' => $amil?->id ?? Ustadz::factory(),
            'jumlah_distribusi' => $this->faker->numberBetween(500000, 5000000),
            'jenis_bantuan' => $this->faker->randomElement([
                'bantuan_langsung_tunai',
                'bantuan_pendidikan',
                'bantuan_kesehatan',
                'modal_usaha',
                'bantuan_rumah',
                'bantuan_makanan',
                'bantuan_pakaian',
                'bantuan_lainnya'
            ]),
            'nama_program' => $this->faker->randomElement([
                'Bantuan Langsung Tunai',
                'Program Sembako',
                'Bantuan Pendidikan',
                'Bantuan Kesehatan',
                'Bantuan Modal Usaha',
                'Bantuan Perumahan'
            ]),
            'deskripsi_program' => $this->faker->sentence(),
            'tanggal_distribusi' => $this->faker->dateTimeBetween('-1 year', 'now'),
            'lokasi_distribusi' => $this->faker->address(),
            'data_penerima' => json_encode([
                'nama' => $mustahik?->nama_lengkap ?? $this->faker->name(),
                'alamat' => $this->faker->address(),
                'no_telepon' => $this->faker->phoneNumber()
            ]),
            'jumlah_penerima' => $this->faker->numberBetween(1, 5),
            'keterangan_penerima' => $this->faker->optional(0.4)->sentence(),
            'catatan' => $this->faker->optional(0.4)->sentence(),
            'dokumen_pendukung' => $this->faker->optional(0.6)->sentence(),
            'foto_distribusi' => $this->faker->optional(0.7)->sentence(),
            'status' => $this->faker->randomElement(['direncanakan', 'berlangsung', 'selesai', 'dibatalkan']),
            'verifikator_id' => $verifikator?->id ?? Ustadz::factory(),
            'tanggal_verifikasi' => $this->faker->optional(0.7)->dateTimeBetween('-1 year', 'now'),
            'catatan_verifikasi' => $this->faker->optional(0.4)->sentence(),
        ];
    }

    /**
     * Indicate that the distribution is completed.
     */
    public function terdistribusi(): static
    {
        return $this->state(fn(array $attributes) => [
            'status' => 'selesai',
            'tanggal_verifikasi' => $this->faker->dateTimeBetween('-1 year', 'now'),
        ]);
    }

    /**
     * Indicate that the distribution is for cash assistance.
     */
    public function uangTunai(): static
    {
        return $this->state(fn(array $attributes) => [
            'jenis_bantuan' => 'bantuan_langsung_tunai',
        ]);
    }

    /**
     * Indicate that the distribution is for food assistance.
     */
    public function sembako(): static
    {
        return $this->state(fn(array $attributes) => [
            'jenis_bantuan' => 'bantuan_makanan',
        ]);
    }
}
