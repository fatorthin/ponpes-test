<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ZakatTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $zakatTypes = [
            [
                'kode_jenis' => 'ZF001',
                'nama_jenis' => 'Zakat Fitrah',
                'deskripsi' => 'Zakat yang wajib dikeluarkan setiap muslim pada bulan Ramadhan',
                'kategori' => 'zakat_fitrah',
                'nisab_emas' => null,
                'nisab_perak' => null,
                'nisab_uang' => 0,
                'persentase_zakat' => 0,
                'cara_perhitungan' => '2.5 kg beras atau setara dengan uang',
                'syarat_wajib' => 'Muslim, memiliki kelebihan makanan untuk diri dan keluarganya',
                'is_active' => true,
                'urutan' => 1,
            ],
            [
                'kode_jenis' => 'ZM001',
                'nama_jenis' => 'Zakat Mal (Harta)',
                'deskripsi' => 'Zakat yang dikeluarkan dari harta yang dimiliki',
                'kategori' => 'zakat_mal',
                'nisab_emas' => 85,
                'nisab_perak' => 595,
                'nisab_uang' => 0, // Akan diupdate sesuai harga emas
                'persentase_zakat' => 2.5,
                'cara_perhitungan' => '2.5% dari total harta yang mencapai nisab',
                'syarat_wajib' => 'Muslim, memiliki harta yang mencapai nisab, dimiliki penuh, berkembang, dan melebihi kebutuhan pokok',
                'is_active' => true,
                'urutan' => 2,
            ],
            [
                'kode_jenis' => 'ZP001',
                'nama_jenis' => 'Zakat Profesi',
                'deskripsi' => 'Zakat yang dikeluarkan dari penghasilan profesi',
                'kategori' => 'zakat_profesi',
                'nisab_emas' => 85,
                'nisab_perak' => 595,
                'nisab_uang' => 0, // Akan diupdate sesuai harga emas
                'persentase_zakat' => 2.5,
                'cara_perhitungan' => '2.5% dari penghasilan bersih setelah dikurangi kebutuhan pokok',
                'syarat_wajib' => 'Muslim, memiliki penghasilan yang mencapai nisab',
                'is_active' => true,
                'urutan' => 3,
            ],
            [
                'kode_jenis' => 'ZPD001',
                'nama_jenis' => 'Zakat Perdagangan',
                'deskripsi' => 'Zakat yang dikeluarkan dari hasil perdagangan',
                'kategori' => 'zakat_perdagangan',
                'nisab_emas' => 85,
                'nisab_perak' => 595,
                'nisab_uang' => 0, // Akan diupdate sesuai harga emas
                'persentase_zakat' => 2.5,
                'cara_perhitungan' => '2.5% dari modal + keuntungan - hutang',
                'syarat_wajib' => 'Muslim, memiliki modal perdagangan yang mencapai nisab',
                'is_active' => true,
                'urutan' => 4,
            ],
            [
                'kode_jenis' => 'ZPT001',
                'nama_jenis' => 'Zakat Pertanian',
                'deskripsi' => 'Zakat yang dikeluarkan dari hasil pertanian',
                'kategori' => 'zakat_pertanian',
                'nisab_emas' => null,
                'nisab_perak' => null,
                'nisab_uang' => 0,
                'persentase_zakat' => 5, // 5% jika diairi dengan biaya, 10% jika tidak
                'cara_perhitungan' => '5% atau 10% dari hasil panen tergantung cara pengairan',
                'syarat_wajib' => 'Muslim, memiliki hasil pertanian yang mencapai nisab (5 wasaq)',
                'is_active' => true,
                'urutan' => 5,
            ],
        ];

        foreach ($zakatTypes as $zakatType) {
            \App\Models\ZakatType::create($zakatType);
        }
    }
}
