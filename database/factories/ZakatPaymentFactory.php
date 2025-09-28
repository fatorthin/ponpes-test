<?php

namespace Database\Factories;

use App\Models\Muzakki;
use App\Models\ZakatType;
use App\Models\Ustadz;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ZakatPayment>
 */
class ZakatPaymentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $zakatType = ZakatType::inRandomOrder()->first();
        $muzakki = Muzakki::inRandomOrder()->first();
        $amil = Ustadz::inRandomOrder()->first();

        $jumlahZakat = $this->faker->numberBetween(100000, 10000000);
        $nilaiSatuan = $this->faker->numberBetween(30000, 50000);

        return [
            'kode_pembayaran' => 'ZP' . $this->faker->unique()->numberBetween(1000000, 9999999),
            'muzakki_id' => $muzakki?->id ?? Muzakki::factory(),
            'zakat_type_id' => $zakatType?->id ?? ZakatType::factory(),
            'amil_id' => $amil?->id ?? Ustadz::factory(),
            'jumlah_zakat' => $jumlahZakat,
            'satuan' => $this->faker->randomElement(['kg', 'gram', 'rupiah', 'ekor']),
            'nilai_satuan' => $nilaiSatuan,
            'total_nilai' => $jumlahZakat,
            'nilai_harta' => $this->faker->optional(0.7)->numberBetween(100000000, 1000000000),
            'nisab_harta' => $this->faker->optional(0.7)->numberBetween(85000000, 100000000),
            'detail_harta' => $this->faker->optional(0.5)->sentence(),
            'metode_pembayaran' => $this->faker->randomElement(['tunai', 'transfer', 'ewallet', 'qris']),
            'no_rekening' => $this->faker->optional(0.6)->bankAccountNumber(),
            'nama_bank' => $this->faker->optional(0.6)->randomElement(['BCA', 'Mandiri', 'BNI', 'BRI']),
            'bukti_pembayaran' => $this->faker->optional(0.8)->sentence(),
            'status' => $this->faker->randomElement(['pending', 'lunas', 'gagal', 'dibatalkan']),
            'catatan' => $this->faker->optional(0.3)->sentence(),
            'tanggal_pembayaran' => $this->faker->dateTimeBetween('-1 year', 'now'),
            'tanggal_konfirmasi' => $this->faker->optional(0.8)->dateTimeBetween('-1 year', 'now'),
            'tahun_hijriah' => $this->faker->numberBetween(1440, 1445),
            'bulan_hijriah' => $this->faker->numberBetween(1, 12),
            'doa_muzakki' => $this->faker->optional(0.4)->sentence(),
        ];
    }

    /**
     * Indicate that the payment is completed.
     */
    public function lunas(): static
    {
        return $this->state(fn(array $attributes) => [
            'status' => 'lunas',
            'tanggal_konfirmasi' => $this->faker->dateTimeBetween('-1 year', 'now'),
        ]);
    }

    /**
     * Indicate that the payment is for zakat fitrah.
     */
    public function fitrah(): static
    {
        return $this->state(fn(array $attributes) => [
            'satuan' => 'kg',
            'jumlah_zakat' => 2.5,
            'nilai_satuan' => 35000,
            'total_nilai' => 87500,
            'bulan_hijriah' => 9, // Ramadhan
        ]);
    }

    /**
     * Indicate that the payment is for zakat mal.
     */
    public function mal(): static
    {
        return $this->state(fn(array $attributes) => [
            'satuan' => 'rupiah',
            'nilai_harta' => $this->faker->numberBetween(100000000, 1000000000),
            'nisab_harta' => 85000000,
        ]);
    }
}
