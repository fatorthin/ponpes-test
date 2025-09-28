<?php

namespace Database\Factories;

use App\Models\Santri;
use App\Models\Schedule;
use App\Models\Ustadz;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Attendance>
 */
class AttendanceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $santri = Santri::inRandomOrder()->first();
        $schedule = Schedule::inRandomOrder()->first();
        $ustadz = Ustadz::inRandomOrder()->first();
        $inputBy = User::inRandomOrder()->first();

        $status = $this->faker->randomElement(['hadir', 'izin', 'sakit', 'alpa']);
        $jamMasuk = $status === 'hadir'
            ? $this->faker->dateTimeBetween('07:00', '08:30')
            : null;
        $jamKeluar = $status === 'hadir'
            ? $this->faker->dateTimeBetween('11:30', '12:30')
            : null;

        return [
            'santri_id' => $santri?->id ?? Santri::factory(),
            'schedule_id' => $schedule?->id ?? Schedule::factory(),
            'ustadz_id' => $ustadz?->id ?? Ustadz::factory(),
            'tanggal' => $this->faker->dateTimeBetween('-3 months', 'now'),
            'status' => $status,
            'jam_masuk' => $jamMasuk,
            'jam_keluar' => $jamKeluar,
            'input_by' => $inputBy?->id ?? User::factory(),
            'keterangan' => $status !== 'hadir' ? $this->faker->sentence() : null,
        ];
    }

    /**
     * Indicate that the attendance is present.
     */
    public function hadir(): static
    {
        return $this->state(fn(array $attributes) => [
            'status' => 'hadir',
            'jam_masuk' => $this->faker->dateTimeBetween('07:00', '08:30'),
            'jam_keluar' => $this->faker->dateTimeBetween('11:30', '12:30'),
            'keterangan' => null,
        ]);
    }

    /**
     * Indicate that the attendance is absent.
     */
    public function alpa(): static
    {
        return $this->state(fn(array $attributes) => [
            'status' => 'alpa',
            'jam_masuk' => null,
            'jam_keluar' => null,
            'keterangan' => 'Tidak hadir tanpa keterangan',
        ]);
    }

    /**
     * Indicate that the attendance is sick.
     */
    public function sakit(): static
    {
        return $this->state(fn(array $attributes) => [
            'status' => 'sakit',
            'jam_masuk' => null,
            'jam_keluar' => null,
            'keterangan' => 'Sakit',
        ]);
    }

    /**
     * Indicate that the attendance is with permission.
     */
    public function izin(): static
    {
        return $this->state(fn(array $attributes) => [
            'status' => 'izin',
            'jam_masuk' => null,
            'jam_keluar' => null,
            'keterangan' => 'Izin',
        ]);
    }
}
