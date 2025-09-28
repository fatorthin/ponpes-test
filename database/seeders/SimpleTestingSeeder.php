<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Santri;
use App\Models\Ustadz;
use App\Models\Muzakki;
use App\Models\Mustahik;
use App\Models\ZakatType;
use App\Models\ZakatPayment;
use App\Models\ZakatDistribution;
use App\Models\FinancialTransaction;
use App\Models\Subject;
use App\Models\Kelas;
use App\Models\AcademicYear;
use App\Models\Schedule;
use App\Models\Attendance;

class SimpleTestingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('🌱 Starting Simple Testing Data Seeding...');

        // 1. Create Academic Years first
        $this->command->info('📅 Creating Academic Years...');
        $academicYear = AcademicYear::firstOrCreate([
            'tahun_ajaran' => '2024/2025',
            'semester' => 'Ganjil'
        ], [
            'tanggal_mulai' => '2024-07-01',
            'tanggal_selesai' => '2024-12-31',
            'is_active' => true
        ]);

        // 2. Create Classes
        $this->command->info('🏫 Creating Classes...');
        $kelas1A = Kelas::firstOrCreate([
            'kode_kelas' => '1A'
        ], [
            'nama_kelas' => 'Kelas 1A',
            'tingkat' => 1,
            'academic_year_id' => $academicYear->id,
            'kapasitas' => 30
        ]);

        $kelas1B = Kelas::firstOrCreate([
            'kode_kelas' => '1B'
        ], [
            'nama_kelas' => 'Kelas 1B',
            'tingkat' => 1,
            'academic_year_id' => $academicYear->id,
            'kapasitas' => 30
        ]);

        $kelas2A = Kelas::firstOrCreate([
            'kode_kelas' => '2A'
        ], [
            'nama_kelas' => 'Kelas 2A',
            'tingkat' => 2,
            'academic_year_id' => $academicYear->id,
            'kapasitas' => 30
        ]);

        // 3. Create Subjects
        $this->command->info('📚 Creating Subjects...');
        $subjects = [
            ['kode_mapel' => 'AQ001', 'nama_mapel' => 'Al-Quran', 'kategori' => 'agama', 'jam_pelajaran' => 6],
            ['kode_mapel' => 'HD001', 'nama_mapel' => 'Hadits', 'kategori' => 'agama', 'jam_pelajaran' => 4],
            ['kode_mapel' => 'FQ001', 'nama_mapel' => 'Fiqih', 'kategori' => 'agama', 'jam_pelajaran' => 4],
            ['kode_mapel' => 'AA001', 'nama_mapel' => 'Aqidah Akhlak', 'kategori' => 'agama', 'jam_pelajaran' => 3],
            ['kode_mapel' => 'BA001', 'nama_mapel' => 'Bahasa Arab', 'kategori' => 'bahasa_arab', 'jam_pelajaran' => 5],
            ['kode_mapel' => 'TH001', 'nama_mapel' => 'Tahfidz', 'kategori' => 'agama', 'jam_pelajaran' => 4],
        ];

        foreach ($subjects as $subjectData) {
            Subject::firstOrCreate(
                ['kode_mapel' => $subjectData['kode_mapel']],
                $subjectData
            );
        }

        // 4. Create Users (Admin, Ustadz, Santri)
        $this->command->info('👥 Creating Users...');

        // Admin User
        $admin = User::firstOrCreate([
            'email' => 'admin@ponpes.com'
        ], [
            'name' => 'Administrator',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'is_active' => true
        ]);

        // Create Ustadz Users
        $ustadzs = Ustadz::factory()->count(5)->aktif()->tetap()->create();

        // Create Santri Users and Santris
        $santris = Santri::factory()->count(20)->aktif()->create();

        // 5. Create Muzakkis
        $this->command->info('💰 Creating Muzakkis...');
        $muzakkis = Muzakki::factory()->count(15)->terverifikasi()->create();

        // 6. Create Mustahiks
        $this->command->info('🤲 Creating Mustahiks...');
        $mustahiks = Mustahik::factory()->count(25)->terverifikasi()->create();

        // 7. Create Zakat Types (if not exists)
        $this->command->info('🏷️ Creating Zakat Types...');
        $zakatTypes = [
            [
                'kode_jenis' => 'ZF001',
                'nama_jenis' => 'Zakat Fitrah',
                'kategori' => 'zakat_fitrah',
                'nisab_uang' => 35000,
                'persentase_zakat' => 0,
                'cara_perhitungan' => 'Beras 2.5 kg atau uang setara',
                'syarat_wajib' => 'Muslim yang mampu',
                'is_active' => true,
                'urutan' => 1
            ],
            [
                'kode_jenis' => 'ZM001',
                'nama_jenis' => 'Zakat Mal',
                'kategori' => 'zakat_mal',
                'nisab_emas' => 85,
                'nisab_uang' => 85000000,
                'persentase_zakat' => 2.5,
                'cara_perhitungan' => '2.5% dari harta yang dimiliki',
                'syarat_wajib' => 'Harta mencapai nisab dan haul',
                'is_active' => true,
                'urutan' => 2
            ],
            [
                'kode_jenis' => 'ZP001',
                'nama_jenis' => 'Zakat Profesi',
                'kategori' => 'zakat_profesi',
                'nisab_uang' => 85000000,
                'persentase_zakat' => 2.5,
                'cara_perhitungan' => '2.5% dari penghasilan bulanan',
                'syarat_wajib' => 'Penghasilan mencapai nisab',
                'is_active' => true,
                'urutan' => 3
            ]
        ];

        foreach ($zakatTypes as $zakatTypeData) {
            ZakatType::firstOrCreate(
                ['kode_jenis' => $zakatTypeData['kode_jenis']],
                $zakatTypeData
            );
        }

        // 8. Create Zakat Payments
        $this->command->info('💳 Creating Zakat Payments...');
        ZakatPayment::factory()->count(30)->lunas()->create();

        // 9. Create Zakat Distributions
        $this->command->info('🎁 Creating Zakat Distributions...');
        ZakatDistribution::factory()->count(20)->terdistribusi()->create();

        // 10. Create Schedules
        $this->command->info('📅 Creating Schedules...');
        $kelasList = Kelas::all();
        $subjects = Subject::all();
        $ustadzs = Ustadz::all();

        if ($kelasList->isNotEmpty() && $subjects->isNotEmpty() && $ustadzs->isNotEmpty()) {
            foreach ($kelasList as $kelas) {
                // Create 2-3 schedules per class
                $scheduleCount = rand(2, 3);
                for ($i = 0; $i < $scheduleCount; $i++) {
                    \App\Models\Schedule::create([
                        'kelas_id' => $kelas->id,
                        'subject_id' => $subjects->random()->id,
                        'ustadz_id' => $ustadzs->random()->id,
                        'academic_year_id' => $academicYear->id,
                        'hari' => fake()->randomElement(['senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu']),
                        'jam_mulai' => fake()->randomElement(['07:00', '08:00', '09:00', '10:00', '11:00', '13:00', '14:00', '15:00']),
                        'jam_selesai' => fake()->randomElement(['08:00', '09:00', '10:00', '11:00', '12:00', '14:00', '15:00', '16:00']),
                        'ruangan' => 'Ruang ' . fake()->numberBetween(1, 20),
                        'catatan' => fake()->optional(0.3)->sentence(),
                        'is_active' => true,
                    ]);
                }
            }
        }

        // 11. Create Attendances
        $this->command->info('📋 Creating Attendances...');
        $schedules = Schedule::all();
        $santris = Santri::all();

        if ($schedules->isNotEmpty() && $santris->isNotEmpty()) {
            foreach ($schedules as $schedule) {
                // Create attendance for 5-15 students per schedule
                $attendanceCount = rand(5, 15);
                $selectedSantris = $santris->random($attendanceCount);

                foreach ($selectedSantris as $santri) {
                    Attendance::create([
                        'santri_id' => $santri->id,
                        'schedule_id' => $schedule->id,
                        'ustadz_id' => $schedule->ustadz_id,
                        'tanggal' => fake()->dateTimeBetween('-30 days', 'now'),
                        'status' => fake()->randomElement(['hadir', 'izin', 'sakit', 'alpa']),
                        'jam_masuk' => fake()->optional(0.8)->time('H:i'),
                        'jam_keluar' => fake()->optional(0.7)->time('H:i'),
                        'keterangan' => fake()->optional(0.3)->sentence(),
                        'bukti_izin' => fake()->optional(0.1)->url(),
                        'input_by' => $schedule->ustadz->user_id,
                    ]);
                }
            }
        }

        // 12. Create Financial Transactions
        $this->command->info('💸 Creating Financial Transactions...');

        // SPP Payments
        FinancialTransaction::factory()->count(15)->spp()->create();

        // Teacher Salaries
        FinancialTransaction::factory()->count(10)->gajiUstadz()->create();

        // Other transactions
        FinancialTransaction::factory()->count(20)->pemasukan()->create();
        FinancialTransaction::factory()->count(15)->pengeluaran()->create();

        $this->command->info('✅ Simple testing data seeding completed successfully!');
        $this->command->info('📊 Summary:');
        $this->command->info('   - Users: ' . User::count());
        $this->command->info('   - Santris: ' . Santri::count());
        $this->command->info('   - Ustadzs: ' . Ustadz::count());
        $this->command->info('   - Muzakkis: ' . Muzakki::count());
        $this->command->info('   - Mustahiks: ' . Mustahik::count());
        $this->command->info('   - Zakat Payments: ' . ZakatPayment::count());
        $this->command->info('   - Zakat Distributions: ' . ZakatDistribution::count());
        $this->command->info('   - Financial Transactions: ' . FinancialTransaction::count());
        $this->command->info('   - Subjects: ' . Subject::count());
        $this->command->info('   - Classes: ' . Kelas::count());
        $this->command->info('   - Schedules: ' . Schedule::count());
        $this->command->info('   - Attendances: ' . Attendance::count());
        $this->command->info('   - Academic Years: ' . AcademicYear::count());
    }
}
