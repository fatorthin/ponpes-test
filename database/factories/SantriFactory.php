<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Kelas;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Santri>
 */
class SantriFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $jenisKelamin = $this->faker->randomElement(['L', 'P']);
        $namaLengkap = $jenisKelamin === 'L'
            ? $this->faker->firstNameMale() . ' ' . $this->faker->lastName()
            : $this->faker->firstNameFemale() . ' ' . $this->faker->lastName();

        return [
            'user_id' => User::factory(),
            'nis' => 'S' . $this->faker->unique()->numberBetween(10000, 99999),
            'nama_lengkap' => $namaLengkap,
            'nama_panggilan' => $this->faker->firstName(),
            'jenis_kelamin' => $jenisKelamin,
            'tanggal_lahir' => $this->faker->dateTimeBetween('-18 years', '-12 years'),
            'tempat_lahir' => $this->faker->city(),
            'alamat_lengkap' => $this->faker->address(),
            'no_telepon' => $this->faker->phoneNumber(),
            'foto' => null,
            'nama_ayah' => $this->faker->name('male'),
            'nama_ibu' => $this->faker->name('female'),
            'pekerjaan_ayah' => $this->faker->jobTitle(),
            'pekerjaan_ibu' => $this->faker->jobTitle(),
            'no_telepon_ortu' => $this->faker->phoneNumber(),
            'alamat_ortu' => $this->faker->address(),
            'asal_sekolah' => 'SD/MI ' . $this->faker->company(),
            'kelas_terakhir' => $this->faker->randomElement(['6', '7', '8', '9']),
            'kelas_id' => null, // Will be set after classes are created
            'kamar_asrama' => 'Kamar ' . $this->faker->numberBetween(1, 50),
            'status' => $this->faker->randomElement(['aktif', 'alumni', 'drop_out', 'pindah']),
            'tanggal_masuk' => $this->faker->dateTimeBetween('-3 years', 'now'),
            'tanggal_keluar' => $this->faker->optional(0.1)->dateTimeBetween('-1 year', 'now'),
            'golongan_darah' => $this->faker->randomElement(['A', 'B', 'AB', 'O']),
            'riwayat_penyakit' => $this->faker->optional(0.2)->sentence(),
            'alergi' => $this->faker->optional(0.1)->sentence(),
        ];
    }

    /**
     * Indicate that the santri is active.
     */
    public function aktif(): static
    {
        return $this->state(fn(array $attributes) => [
            'status' => 'aktif',
            'tanggal_keluar' => null,
        ]);
    }

    /**
     * Indicate that the santri is alumni.
     */
    public function alumni(): static
    {
        return $this->state(fn(array $attributes) => [
            'status' => 'alumni',
            'tanggal_keluar' => $this->faker->dateTimeBetween('-1 year', 'now'),
        ]);
    }
}
