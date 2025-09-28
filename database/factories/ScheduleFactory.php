<?php

namespace Database\Factories;

use App\Models\Kelas;
use App\Models\Subject;
use App\Models\Ustadz;
use App\Models\AcademicYear;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Schedule>
 */
class ScheduleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $kelas = Kelas::inRandomOrder()->first();
        $subject = Subject::inRandomOrder()->first();
        $ustadz = Ustadz::inRandomOrder()->first();
        $academicYear = AcademicYear::inRandomOrder()->first();

        $days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
        $startTimes = ['07:00', '08:00', '09:00', '10:00', '11:00', '13:00', '14:00', '15:00', '16:00'];
        $endTimes = ['08:00', '09:00', '10:00', '11:00', '12:00', '14:00', '15:00', '16:00', '17:00'];

        $startTime = $this->faker->randomElement($startTimes);
        $endTime = $this->faker->randomElement($endTimes);

        return [
            'class_id' => $kelas?->id ?? Kelas::factory(),
            'subject_id' => $subject?->id ?? Subject::factory(),
            'ustadz_id' => $ustadz?->id ?? Ustadz::factory(),
            'academic_year_id' => $academicYear?->id ?? AcademicYear::factory(),
            'hari' => $this->faker->randomElement($days),
            'jam_mulai' => $startTime,
            'jam_selesai' => $endTime,
            'ruangan' => 'Ruang ' . $this->faker->numberBetween(1, 20),
            'catatan' => $this->faker->optional(0.3)->sentence(),
            'is_active' => true,
        ];
    }

    /**
     * Indicate that the schedule is for Monday.
     */
    public function senin(): static
    {
        return $this->state(fn(array $attributes) => [
            'hari' => 'senin',
        ]);
    }

    /**
     * Indicate that the schedule is for Friday.
     */
    public function jumat(): static
    {
        return $this->state(fn(array $attributes) => [
            'hari' => 'jumat',
        ]);
    }

    /**
     * Indicate that the schedule is in the morning.
     */
    public function pagi(): static
    {
        return $this->state(fn(array $attributes) => [
            'jam_mulai' => $this->faker->randomElement(['07:00', '08:00', '09:00']),
            'jam_selesai' => $this->faker->randomElement(['08:00', '09:00', '10:00']),
        ]);
    }

    /**
     * Indicate that the schedule is in the afternoon.
     */
    public function siang(): static
    {
        return $this->state(fn(array $attributes) => [
            'jam_mulai' => $this->faker->randomElement(['13:00', '14:00', '15:00']),
            'jam_selesai' => $this->faker->randomElement(['14:00', '15:00', '16:00']),
        ]);
    }
}
