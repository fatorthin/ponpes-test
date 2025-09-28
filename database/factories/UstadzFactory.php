<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Ustadz>
 */
class UstadzFactory extends Factory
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
            'nip' => 'U' . $this->faker->unique()->numberBetween(10000, 99999),
            'nama_lengkap' => $namaLengkap,
            'nama_panggilan' => $this->faker->firstName(),
            'jenis_kelamin' => $jenisKelamin,
            'tanggal_lahir' => $this->faker->dateTimeBetween('-50 years', '-25 years'),
            'tempat_lahir' => $this->faker->city(),
            'alamat_lengkap' => $this->faker->address(),
            'no_telepon' => $this->faker->phoneNumber(),
            'foto' => null,
            'pendidikan_terakhir' => $this->faker->randomElement(['S1', 'S2', 'S3', 'D3', 'SMA']),
            'institusi_pendidikan' => $this->faker->randomElement([
                'UIN Syarif Hidayatullah Jakarta',
                'IAIN Sunan Ampel Surabaya',
                'UIN Maulana Malik Ibrahim Malang',
                'IAIN Walisongo Semarang',
                'Universitas Islam Negeri Yogyakarta'
            ]),
            'jurusan' => $this->faker->randomElement([
                'Pendidikan Agama Islam',
                'Tafsir Hadits',
                'Fiqih',
                'Aqidah Akhlak',
                'Bahasa Arab',
                'Sejarah Kebudayaan Islam'
            ]),
            'tahun_lulus' => $this->faker->year(),
            'status' => $this->faker->randomElement(['aktif', 'tidak_aktif', 'pensiun']),
            'tanggal_masuk' => $this->faker->dateTimeBetween('-10 years', 'now'),
            'tanggal_keluar' => $this->faker->optional(0.1)->dateTimeBetween('-1 year', 'now'),
            'jenis_pegawai' => $this->faker->randomElement(['tetap', 'honorer', 'kontrak']),
            'keahlian_khusus' => $this->faker->randomElement([
                'Tahfidz Al-Quran',
                'Bahasa Arab',
                'Fiqih',
                'Hadits',
                'Tafsir',
                'Aqidah',
                'Sejarah Islam'
            ]),
            'sertifikasi' => $this->faker->optional(0.7)->sentence(),
            'pengalaman_mengajar' => $this->faker->numberBetween(1, 20) . ' tahun',
            'gaji_pokok' => $this->faker->numberBetween(2000000, 8000000),
            'tunjangan' => $this->faker->numberBetween(500000, 2000000),
        ];
    }

    /**
     * Indicate that the ustadz is active.
     */
    public function aktif(): static
    {
        return $this->state(fn(array $attributes) => [
            'status' => 'aktif',
            'tanggal_keluar' => null,
        ]);
    }

    /**
     * Indicate that the ustadz is permanent employee.
     */
    public function tetap(): static
    {
        return $this->state(fn(array $attributes) => [
            'jenis_pegawai' => 'tetap',
        ]);
    }
}
