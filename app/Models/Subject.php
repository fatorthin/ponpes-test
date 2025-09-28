<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Subject extends Model
{
    use HasFactory;
    protected $fillable = [
        'kode_mapel',
        'nama_mapel',
        'deskripsi',
        'kategori',
        'jam_pelajaran',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // Relationships
    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class);
    }

    // Accessors
    public function getNamaMapelAttribute($value)
    {
        return ucwords($value);
    }

    public function getKategoriAttribute($value)
    {
        $kategori = [
            'agama' => 'Agama',
            'bahasa_arab' => 'Bahasa Arab',
            'bahasa_inggris' => 'Bahasa Inggris',
            'umum' => 'Umum',
            'keterampilan' => 'Keterampilan',
            'ekstrakurikuler' => 'Ekstrakurikuler',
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
}
