<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Muzakki>
 */
class MuzakkiFactory extends Factory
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
            'kode_muzakki' => 'MZ' . $this->faker->unique()->numberBetween(10000, 99999),
            'nama_lengkap' => $namaLengkap,
            'nama_panggilan' => $this->faker->firstName(),
            'jenis_kelamin' => $jenisKelamin,
            'tanggal_lahir' => $this->faker->dateTimeBetween('-60 years', '-18 years'),
            'tempat_lahir' => $this->faker->city(),
            'alamat_lengkap' => $this->faker->address(),
            'no_telepon' => $this->faker->phoneNumber(),
            'email' => $this->faker->unique()->safeEmail(),
            'foto' => null,
            'pekerjaan' => $this->faker->jobTitle(),
            'nama_perusahaan' => $this->faker->optional(0.7)->company(),
            'alamat_perusahaan' => $this->faker->optional(0.7)->address(),
            'no_telepon_perusahaan' => $this->faker->optional(0.7)->phoneNumber(),
            'kategori' => $this->faker->randomElement(['individu', 'perusahaan', 'instansi', 'yayasan']),
            'status' => $this->faker->randomElement(['aktif', 'tidak_aktif', 'blacklist']),
            'penghasilan_bulanan' => $this->faker->numberBetween(5000000, 50000000),
            'sumber_penghasilan' => $this->faker->sentence(),
            'catatan' => $this->faker->optional(0.3)->sentence(),
            'tanggal_daftar' => $this->faker->dateTimeBetween('-2 years', 'now'),
            'tanggal_terakhir_bayar' => $this->faker->optional(0.7)->dateTimeBetween('-1 year', 'now'),
        ];
    }

    /**
     * Indicate that the muzakki is verified.
     */
    public function terverifikasi(): static
    {
        return $this->state(fn(array $attributes) => [
            'status' => 'aktif',
        ]);
    }

    /**
     * Indicate that the muzakki is individual.
     */
    public function individu(): static
    {
        return $this->state(fn(array $attributes) => [
            'kategori' => 'individu',
            'nama_perusahaan' => null,
            'alamat_perusahaan' => null,
            'no_telepon_perusahaan' => null,
        ]);
    }

    /**
     * Indicate that the muzakki is company.
     */
    public function perusahaan(): static
    {
        return $this->state(fn(array $attributes) => [
            'kategori' => 'perusahaan',
        ]);
    }
}
