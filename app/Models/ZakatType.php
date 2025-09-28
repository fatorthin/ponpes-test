<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ZakatType extends Model
{
    use HasFactory;
    protected $fillable = [
        'kode_jenis',
        'nama_jenis',
        'deskripsi',
        'kategori',
        'nisab_emas',
        'nisab_perak',
        'nisab_uang',
        'persentase_zakat',
        'cara_perhitungan',
        'syarat_wajib',
        'is_active',
        'urutan',
    ];

    protected $casts = [
        'nisab_emas' => 'decimal:2',
        'nisab_perak' => 'decimal:2',
        'nisab_uang' => 'decimal:2',
        'persentase_zakat' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    // Relationships
    public function zakatPayments(): HasMany
    {
        return $this->hasMany(ZakatPayment::class);
    }

    // Accessors
    public function getNamaJenisAttribute($value)
    {
        return ucwords($value);
    }

    public function getKategoriAttribute($value)
    {
        $kategori = [
            'zakat_fitrah' => 'Zakat Fitrah',
            'zakat_mal' => 'Zakat Mal',
            'zakat_profesi' => 'Zakat Profesi',
            'zakat_perdagangan' => 'Zakat Perdagangan',
            'zakat_pertanian' => 'Zakat Pertanian',
            'zakat_ternak' => 'Zakat Ternak',
            'zakat_emas_perak' => 'Zakat Emas & Perak',
            'zakat_investasi' => 'Zakat Investasi',
        ];

        return $kategori[$value] ?? $value;
    }

    // Scopes
    public function scopeAktif($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByKategori($query, $kategori)
    {
        return $query->where('kategori', $kategori);
    }

    // Methods
    public function hitungZakat($nilaiHarta)
    {
        if ($nilaiHarta < $this->nisab_uang) {
            return 0;
        }

        return ($nilaiHarta * $this->persentase_zakat) / 100;
    }

    public function cekNisab($nilaiHarta)
    {
        return $nilaiHarta >= $this->nisab_uang;
    }
}
