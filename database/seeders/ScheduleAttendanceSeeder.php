<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Schedule;
use App\Models\Attendance;
use App\Models\Kelas;
use App\Models\Subject;
use App\Models\Ustadz;
use App\Models\AcademicYear;
use App\Models\Santri;

class ScheduleAttendanceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('📅 Creating Schedules and Attendances...');

        // Get existing data
        $kelas = Kelas::all();
        $subjects = Subject::all();
        $ustadzs = Ustadz::all();
        $academicYears = AcademicYear::all();
        $santris = Santri::all();

        if ($kelas->isEmpty() || $subjects->isEmpty() || $ustadzs->isEmpty() || $academicYears->isEmpty()) {
            $this->command->error('❌ Missing required data for schedules. Please run TestingSeeder first.');
            return;
        }

        // Create Schedules
        $this->command->info('📅 Creating Schedules...');
        $schedules = [];

        for ($i = 0; $i < 25; $i++) {
            $schedule = Schedule::create([
                'kelas_id' => $kelas->random()->id,
                'subject_id' => $subjects->random()->id,
                'ustadz_id' => $ustadzs->random()->id,
                'academic_year_id' => $academicYears->random()->id,
                'hari' => fake()->randomElement(['senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu', 'minggu']),
                'jam_mulai' => fake()->randomElement(['07:00', '08:00', '09:00', '10:00', '11:00', '13:00', '14:00', '15:00', '16:00']),
                'jam_selesai' => fake()->randomElement(['08:00', '09:00', '10:00', '11:00', '12:00', '14:00', '15:00', '16:00', '17:00']),
                'ruangan' => 'Ruang ' . fake()->numberBetween(1, 20),
                'catatan' => fake()->optional(0.3)->sentence(),
                'is_active' => true,
            ]);

            $schedules[] = $schedule;
        }

        // Create Attendances
        $this->command->info('📋 Creating Attendances...');

        if ($santris->isEmpty() || empty($schedules)) {
            $this->command->error('❌ Missing required data for attendances.');
            return;
        }

        // Create attendances for the last 30 days
        for ($i = 0; $i < 30; $i++) {
            $date = now()->subDays($i);

            // Skip weekends
            if ($date->isWeekend()) continue;

            // Create 50 attendances per day
            for ($j = 0; $j < 50; $j++) {
                $santri = $santris->random();
                $schedule = $schedules[array_rand($schedules)];
                $ustadz = $ustadzs->random();

                $status = fake()->randomElement(['hadir', 'izin', 'sakit', 'alpa']);
                $jamMasuk = $status === 'hadir'
                    ? fake()->dateTimeBetween('07:00', '08:30')
                    : null;
                $jamKeluar = $status === 'hadir'
                    ? fake()->dateTimeBetween('11:30', '12:30')
                    : null;

                Attendance::create([
                    'santri_id' => $santri->id,
                    'schedule_id' => $schedule->id,
                    'ustadz_id' => $ustadz->id,
                    'tanggal' => $date,
                    'status' => $status,
                    'jam_masuk' => $jamMasuk,
                    'jam_keluar' => $jamKeluar,
                    'input_by' => $ustadz->user_id,
                    'keterangan' => $status !== 'hadir' ? fake()->sentence() : null,
                ]);
            }
        }

        $this->command->info('✅ Schedules and Attendances created successfully!');
        $this->command->info('📊 Summary:');
        $this->command->info('   - Schedules: ' . Schedule::count());
        $this->command->info('   - Attendances: ' . Attendance::count());
    }
}
