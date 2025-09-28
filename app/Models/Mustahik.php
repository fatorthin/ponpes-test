<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Mustahik extends Model
{
    use HasFactory;
    protected $fillable = [
        'kode_mustahik',
        'nama_lengkap',
        'nama_panggilan',
        'jenis_kelamin',
        'tanggal_lahir',
        'tempat_lahir',
        'alamat_lengkap',
        'no_telepon',
        'email',
        'foto',
        'status_keluarga',
        'jumlah_anggota_keluarga',
        'data_keluarga',
        'penghasilan_bulanan',
        'sumber_penghasilan',
        'pengeluaran_bulanan',
        'aset_yang_dimiliki',
        'kategori_asnaf',
        'status_verifikasi',
        'alasan_verifikasi',
        'verifikator_id',
        'tanggal_verifikasi',
        'catatan',
        'dokumen_pendukung',
        'tanggal_daftar',
        'tanggal_terakhir_terima',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
        'tanggal_daftar' => 'date',
        'tanggal_terakhir_terima' => 'date',
        'tanggal_verifikasi' => 'datetime',
        'penghasilan_bulanan' => 'decimal:2',
        'data_keluarga' => 'array',
        'dokumen_pendukung' => 'array',
    ];

    // Relationships
    public function verifikator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verifikator_id');
    }

    public function zakatDistributions(): HasMany
    {
        return $this->hasMany(ZakatDistribution::class);
    }

    // Accessors
    public function getNamaLengkapAttribute($value)
    {
        return ucwords($value);
    }

    public function getJenisKelaminAttribute($value)
    {
        return $value === 'L' ? 'Laki-laki' : 'Perempuan';
    }

    public function getKategoriAsnafAttribute($value)
    {
        $kategori = [
            'fakir' => 'Fakir',
            'miskin' => 'Miskin',
            'amil' => 'Amil',
            'muallaf' => 'Muallaf',
            'riqab' => 'Riqab',
            'gharim' => 'Gharim',
            'fisabilillah' => 'Fisabilillah',
            'ibnu_sabil' => 'Ibnu Sabil',
        ];

        return $kategori[$value] ?? $value;
    }

    // Scopes
    public function scopeTerverifikasi($query)
    {
        return $query->where('status_verifikasi', 'terverifikasi');
    }

    public function scopePending($query)
    {
        return $query->where('status_verifikasi', 'pending');
    }

    public function scopeByAsnaf($query, $asnaf)
    {
        return $query->where('kategori_asnaf', $asnaf);
    }

    // Methods
    public function getTotalDistribusiAttribute()
    {
        return $this->zakatDistributions()->where('status', 'selesai')->sum('jumlah_distribusi');
    }

    public function getJumlahDistribusiAttribute()
    {
        return $this->zakatDistributions()->where('status', 'selesai')->count();
    }
}
