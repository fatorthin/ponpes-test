<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KelasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ambil tahun ajaran aktif
        $academicYear = \App\Models\AcademicYear::where('is_active', true)->first();

        if (!$academicYear) {
            return;
        }

        $kelas = [
            [
                'kode_kelas' => 'K001',
                'nama_kelas' => '1A',
                'tingkat' => '1',
                'academic_year_id' => $academicYear->id,
                'wali_kelas_id' => null,
                'kapasitas' => 30,
                'deskripsi' => 'Kelas 1A - Tingkat Dasar',
                'is_active' => true,
            ],
            [
                'kode_kelas' => 'K002',
                'nama_kelas' => '1B',
                'tingkat' => '1',
                'academic_year_id' => $academicYear->id,
                'wali_kelas_id' => null,
                'kapasitas' => 30,
                'deskripsi' => 'Kelas 1B - Tingkat Dasar',
                'is_active' => true,
            ],
            [
                'kode_kelas' => 'K003',
                'nama_kelas' => '2A',
                'tingkat' => '2',
                'academic_year_id' => $academicYear->id,
                'wali_kelas_id' => null,
                'kapasitas' => 30,
                'deskripsi' => 'Kelas 2A - Tingkat Menengah',
                'is_active' => true,
            ],
            [
                'kode_kelas' => 'K004',
                'nama_kelas' => '2B',
                'tingkat' => '2',
                'academic_year_id' => $academicYear->id,
                'wali_kelas_id' => null,
                'kapasitas' => 30,
                'deskripsi' => 'Kelas 2B - Tingkat Menengah',
                'is_active' => true,
            ],
            [
                'kode_kelas' => 'K005',
                'nama_kelas' => '3A',
                'tingkat' => '3',
                'academic_year_id' => $academicYear->id,
                'wali_kelas_id' => null,
                'kapasitas' => 30,
                'deskripsi' => 'Kelas 3A - Tingkat Lanjut',
                'is_active' => true,
            ],
        ];

        foreach ($kelas as $kelasData) {
            \App\Models\Kelas::create($kelasData);
        }
    }
}
