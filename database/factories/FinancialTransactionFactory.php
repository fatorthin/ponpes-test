<?php

namespace Database\Factories;

use App\Models\Santri;
use App\Models\Ustadz;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\FinancialTransaction>
 */
class FinancialTransactionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $transactionType = $this->faker->randomElement(['masuk', 'keluar']);
        $amount = $transactionType === 'masuk'
            ? $this->faker->numberBetween(100000, 10000000)
            : $this->faker->numberBetween(50000, 5000000);

        return [
            'kode_transaksi' => 'TR' . $this->faker->unique()->numberBetween(1000000, 9999999),
            'jenis_transaksi' => $transactionType,
            'kategori' => $transactionType === 'masuk'
                ? $this->faker->randomElement(['spp', 'uang_pangkal', 'uang_makan', 'uang_asrama'])
                : $this->faker->randomElement(['gaji_ustadz', 'operasional', 'maintenance', 'listrik', 'air', 'telepon', 'internet']),
            'jumlah' => $amount,
            'deskripsi' => $this->faker->sentence(),
            'tanggal_transaksi' => $this->faker->dateTimeBetween('-1 year', 'now'),
            'metode_pembayaran' => $this->faker->randomElement(['tunai', 'transfer', 'cek', 'giro']),
            'santri_id' => $this->faker->optional(0.3)->randomElement(Santri::pluck('id')->toArray()),
            'ustadz_id' => $this->faker->optional(0.2)->randomElement(Ustadz::pluck('id')->toArray()),
            'input_by' => User::inRandomOrder()->first()?->id ?? User::factory(),
            'bukti_transaksi' => $this->faker->optional(0.7)->sentence(),
            'catatan' => $this->faker->optional(0.3)->sentence(),
            'status' => $this->faker->randomElement(['pending', 'confirmed', 'cancelled']),
        ];
    }

    /**
     * Indicate that the transaction is income.
     */
    public function pemasukan(): static
    {
        return $this->state(fn(array $attributes) => [
            'jenis_transaksi' => 'masuk',
            'kategori' => $this->faker->randomElement(['spp', 'uang_pangkal', 'uang_makan', 'uang_asrama']),
            'jumlah' => $this->faker->numberBetween(100000, 10000000),
        ]);
    }

    /**
     * Indicate that the transaction is expense.
     */
    public function pengeluaran(): static
    {
        return $this->state(fn(array $attributes) => [
            'jenis_transaksi' => 'keluar',
            'kategori' => $this->faker->randomElement(['gaji_ustadz', 'operasional', 'maintenance', 'listrik', 'air', 'telepon', 'internet']),
            'jumlah' => $this->faker->numberBetween(50000, 5000000),
        ]);
    }

    /**
     * Indicate that the transaction is SPP payment.
     */
    public function spp(): static
    {
        return $this->state(fn(array $attributes) => [
            'jenis_transaksi' => 'masuk',
            'kategori' => 'spp',
            'santri_id' => Santri::inRandomOrder()->first()?->id ?? Santri::factory(),
        ]);
    }

    /**
     * Indicate that the transaction is teacher salary.
     */
    public function gajiUstadz(): static
    {
        return $this->state(fn(array $attributes) => [
            'jenis_transaksi' => 'keluar',
            'kategori' => 'gaji_ustadz',
            'ustadz_id' => Ustadz::inRandomOrder()->first()?->id ?? Ustadz::factory(),
        ]);
    }
}
