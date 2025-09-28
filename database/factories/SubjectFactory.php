<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Subject>
 */
class SubjectFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $subjects = [
            'Al-Quran' => 'AQ',
            'Hadits' => 'HD',
            'Fiqih' => 'FQ',
            'Aqidah Akhlak' => 'AA',
            'Sejarah Kebudayaan Islam' => 'SKI',
            'Bahasa Arab' => 'BA',
            'Tahfidz' => 'TH',
            'Tafsir' => 'TF',
            'Ushul Fiqh' => 'UF',
            'Ilmu Kalam' => 'IK',
            'Tasawuf' => 'TS',
            'Nahwu Shorof' => 'NS',
            'Balaghah' => 'BG',
            'Mantiq' => 'MT',
            'Faraidh' => 'FR',
        ];

        $subjectName = $this->faker->randomElement(array_keys($subjects));
        $subjectCode = $subjects[$subjectName];

        return [
            'kode_mapel' => $subjectCode . $this->faker->numberBetween(100, 999),
            'nama_mapel' => $subjectName,
            'deskripsi' => $this->faker->sentence(),
            'kategori' => $this->faker->randomElement(['agama', 'bahasa_arab', 'bahasa_inggris', 'umum', 'keterampilan', 'ekstrakurikuler']),
            'jam_pelajaran' => $this->faker->numberBetween(1, 6),
        ];
    }

    /**
     * Indicate that the subject is Quran related.
     */
    public function alQuran(): static
    {
        return $this->state(fn(array $attributes) => [
            'nama_mapel' => 'Al-Quran',
            'kode_mapel' => 'AQ' . $this->faker->numberBetween(100, 999),
            'kategori' => 'agama',
        ]);
    }

    /**
     * Indicate that the subject is Hadits related.
     */
    public function hadits(): static
    {
        return $this->state(fn(array $attributes) => [
            'nama_mapel' => 'Hadits',
            'kode_mapel' => 'HD' . $this->faker->numberBetween(100, 999),
            'kategori' => 'agama',
        ]);
    }

    /**
     * Indicate that the subject is Fiqih related.
     */
    public function fiqih(): static
    {
        return $this->state(fn(array $attributes) => [
            'nama_mapel' => 'Fiqih',
            'kode_mapel' => 'FQ' . $this->faker->numberBetween(100, 999),
            'kategori' => 'agama',
        ]);
    }
}
