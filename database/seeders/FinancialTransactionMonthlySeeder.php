<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\FinancialTransaction;
use App\Models\Santri;
use App\Models\Ustadz;
use App\Models\User;
use Carbon\Carbon;

class FinancialTransactionMonthlySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('💰 Creating Monthly Financial Transactions for 2024-2025...');

        $santris = Santri::all();
        $ustadzs = Ustadz::all();
        $users = User::all();

        if ($santris->isEmpty() || $ustadzs->isEmpty() || $users->isEmpty()) {
            $this->command->error('Missing required data. Please run SimpleTestingSeeder first.');
            return;
        }

        // Categories for income (pemasukan)
        $incomeCategories = [
            'spp' => ['min' => 500000, 'max' => 2000000],
            'uang_pangkal' => ['min' => 1000000, 'max' => 5000000],
            'uang_makan' => ['min' => 300000, 'max' => 800000],
            'uang_asrama' => ['min' => 200000, 'max' => 600000],
        ];

        // Categories for expense (pengeluaran)
        $expenseCategories = [
            'gaji_ustadz' => ['min' => 2000000, 'max' => 8000000],
            'operasional' => ['min' => 500000, 'max' => 3000000],
            'maintenance' => ['min' => 300000, 'max' => 2000000],
            'listrik' => ['min' => 400000, 'max' => 1500000],
            'air' => ['min' => 200000, 'max' => 800000],
            'telepon' => ['min' => 100000, 'max' => 500000],
            'internet' => ['min' => 150000, 'max' => 600000],
        ];

        $transactionCounter = 1;

        // Generate for years 2024 and 2025
        for ($year = 2024; $year <= 2025; $year++) {
            $this->command->info("📅 Generating transactions for year {$year}...");

            // Generate for each month (1-12)
            for ($month = 1; $month <= 12; $month++) {
                $this->command->info("   📆 Month {$month}/{$year}...");

                // Generate income transactions (minimum 5 per category)
                foreach ($incomeCategories as $category => $amountRange) {
                    $transactionCount = rand(5, 12); // 5-12 transactions per category per month

                    for ($i = 0; $i < $transactionCount; $i++) {
                        $date = Carbon::create($year, $month, rand(1, 28));
                        $amount = rand($amountRange['min'], $amountRange['max']);

                        FinancialTransaction::create([
                            'kode_transaksi' => 'TR' . str_pad($transactionCounter++, 7, '0', STR_PAD_LEFT),
                            'jenis_transaksi' => 'masuk',
                            'kategori' => $category,
                            'jumlah' => $amount,
                            'deskripsi' => $this->getIncomeDescription($category, $month, $year),
                            'tanggal_transaksi' => $date,
                            'metode_pembayaran' => fake()->randomElement(['tunai', 'transfer', 'cek']),
                            'santri_id' => $category === 'spp' || $category === 'uang_pangkal' || $category === 'uang_makan' || $category === 'uang_asrama'
                                ? $santris->random()->id
                                : null,
                            'ustadz_id' => null,
                            'input_by' => $users->random()->id,
                            'bukti_transaksi' => fake()->optional(0.8)->sentence(),
                            'catatan' => fake()->optional(0.2)->sentence(),
                            'status' => fake()->randomElement(['confirmed', 'pending', 'cancelled']),
                        ]);
                    }
                }

                // Generate expense transactions (minimum 5 per category)
                foreach ($expenseCategories as $category => $amountRange) {
                    $transactionCount = rand(5, 10); // 5-10 transactions per category per month

                    for ($i = 0; $i < $transactionCount; $i++) {
                        $date = Carbon::create($year, $month, rand(1, 28));
                        $amount = rand($amountRange['min'], $amountRange['max']);

                        FinancialTransaction::create([
                            'kode_transaksi' => 'TR' . str_pad($transactionCounter++, 7, '0', STR_PAD_LEFT),
                            'jenis_transaksi' => 'keluar',
                            'kategori' => $category,
                            'jumlah' => $amount,
                            'deskripsi' => $this->getExpenseDescription($category, $month, $year),
                            'tanggal_transaksi' => $date,
                            'metode_pembayaran' => fake()->randomElement(['tunai', 'transfer', 'cek', 'giro']),
                            'santri_id' => null,
                            'ustadz_id' => $category === 'gaji_ustadz' ? $ustadzs->random()->id : null,
                            'input_by' => $users->random()->id,
                            'bukti_transaksi' => fake()->optional(0.9)->sentence(),
                            'catatan' => fake()->optional(0.3)->sentence(),
                            'status' => fake()->randomElement(['confirmed', 'pending', 'cancelled']),
                        ]);
                    }
                }
            }
        }

        $this->command->info('✅ Monthly Financial Transactions created successfully!');
        $this->command->info('📊 Summary:');
        $this->command->info('   - Total Financial Transactions: ' . FinancialTransaction::count());
        $this->command->info('   - Income Transactions: ' . FinancialTransaction::where('jenis_transaksi', 'masuk')->count());
        $this->command->info('   - Expense Transactions: ' . FinancialTransaction::where('jenis_transaksi', 'keluar')->count());
    }

    private function getIncomeDescription($category, $month, $year)
    {
        $monthNames = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember'
        ];

        $descriptions = [
            'spp' => "Pembayaran SPP {$monthNames[$month]} {$year}",
            'uang_pangkal' => "Pembayaran Uang Pangkal {$monthNames[$month]} {$year}",
            'uang_makan' => "Pembayaran Uang Makan {$monthNames[$month]} {$year}",
            'uang_asrama' => "Pembayaran Uang Asrama {$monthNames[$month]} {$year}",
        ];

        return $descriptions[$category] ?? "Transaksi {$category} {$monthNames[$month]} {$year}";
    }

    private function getExpenseDescription($category, $month, $year)
    {
        $monthNames = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember'
        ];

        $descriptions = [
            'gaji_ustadz' => "Pembayaran Gaji Ustadz {$monthNames[$month]} {$year}",
            'operasional' => "Biaya Operasional {$monthNames[$month]} {$year}",
            'maintenance' => "Biaya Maintenance {$monthNames[$month]} {$year}",
            'listrik' => "Tagihan Listrik {$monthNames[$month]} {$year}",
            'air' => "Tagihan Air {$monthNames[$month]} {$year}",
            'telepon' => "Tagihan Telepon {$monthNames[$month]} {$year}",
            'internet' => "Tagihan Internet {$monthNames[$month]} {$year}",
        ];

        return $descriptions[$category] ?? "Transaksi {$category} {$monthNames[$month]} {$year}";
    }
}
