<?php

namespace Database\Factories;

use App\Models\Ustadz;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Mustahik>
 */
class MustahikFactory extends Factory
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
            'kode_mustahik' => 'MH' . $this->faker->unique()->numberBetween(10000, 99999),
            'nama_lengkap' => $namaLengkap,
            'nama_panggilan' => $this->faker->firstName(),
            'jenis_kelamin' => $jenisKelamin,
            'tanggal_lahir' => $this->faker->dateTimeBetween('-70 years', '-18 years'),
            'tempat_lahir' => $this->faker->city(),
            'alamat_lengkap' => $this->faker->address(),
            'no_telepon' => $this->faker->phoneNumber(),
            'email' => $this->faker->optional(0.5)->safeEmail(),
            'foto' => null,
            'status_keluarga' => $this->faker->randomElement(['kepala_keluarga', 'istri', 'anak', 'orang_tua', 'lainnya']),
            'jumlah_anggota_keluarga' => $this->faker->numberBetween(1, 10),
            'data_keluarga' => json_encode([
                'anggota' => $this->faker->numberBetween(1, 5),
                'anak' => $this->faker->numberBetween(0, 4),
                'lansia' => $this->faker->numberBetween(0, 2)
            ]),
            'penghasilan_bulanan' => $this->faker->numberBetween(0, 2000000),
            'sumber_penghasilan' => $this->faker->randomElement(['tidak_bekerja', 'buruh', 'petani', 'pedagang_kecil', 'pengangguran', 'lansia']),
            'pengeluaran_bulanan' => $this->faker->numberBetween(1000000, 3000000),
            'aset_yang_dimiliki' => $this->faker->optional(0.3)->sentence(),
            'kategori_asnaf' => $this->faker->randomElement([
                'fakir',
                'miskin',
                'amil',
                'muallaf',
                'riqab',
                'gharim',
                'fisabilillah',
                'ibnu_sabil'
            ]),
            'status_verifikasi' => $this->faker->randomElement(['pending', 'terverifikasi', 'ditolak']),
            'alasan_verifikasi' => $this->faker->optional(0.4)->sentence(),
            'verifikator_id' => Ustadz::inRandomOrder()->first()?->id,
            'tanggal_verifikasi' => $this->faker->optional(0.7)->dateTimeBetween('-1 year', 'now'),
            'catatan' => $this->faker->optional(0.3)->sentence(),
            'dokumen_pendukung' => $this->faker->optional(0.6)->sentence(),
            'tanggal_daftar' => $this->faker->dateTimeBetween('-2 years', 'now'),
            'tanggal_terakhir_terima' => $this->faker->optional(0.7)->dateTimeBetween('-1 year', 'now'),
        ];
    }

    /**
     * Indicate that the mustahik is verified.
     */
    public function terverifikasi(): static
    {
        return $this->state(fn(array $attributes) => [
            'status_verifikasi' => 'terverifikasi',
            'tanggal_verifikasi' => $this->faker->dateTimeBetween('-1 year', 'now'),
        ]);
    }

    /**
     * Indicate that the mustahik is fakir.
     */
    public function fakir(): static
    {
        return $this->state(fn(array $attributes) => [
            'kategori_asnaf' => 'fakir',
            'penghasilan_bulanan' => $this->faker->numberBetween(0, 1000000),
        ]);
    }

    /**
     * Indicate that the mustahik is miskin.
     */
    public function miskin(): static
    {
        return $this->state(fn(array $attributes) => [
            'kategori_asnaf' => 'miskin',
            'penghasilan_bulanan' => $this->faker->numberBetween(1000000, 2000000),
        ]);
    }
}
