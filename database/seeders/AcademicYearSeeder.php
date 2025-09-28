<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AcademicYearSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $academicYears = [
            [
                'tahun_ajaran' => '2024/2025',
                'semester' => 'Ganjil',
                'tanggal_mulai' => '2024-07-15',
                'tanggal_selesai' => '2024-12-20',
                'is_active' => true,
                'deskripsi' => 'Tahun Ajaran 2024/2025 Semester Ganjil',
            ],
            [
                'tahun_ajaran' => '2024/2025',
                'semester' => 'Genap',
                'tanggal_mulai' => '2025-01-06',
                'tanggal_selesai' => '2025-06-20',
                'is_active' => false,
                'deskripsi' => 'Tahun Ajaran 2024/2025 Semester Genap',
            ],
        ];

        foreach ($academicYears as $academicYear) {
            \App\Models\AcademicYear::create($academicYear);
        }
    }
}
