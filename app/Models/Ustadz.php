<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ustadz extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'nip',
        'nama_lengkap',
        'nama_panggilan',
        'jenis_kelamin',
        'tanggal_lahir',
        'tempat_lahir',
        'alamat_lengkap',
        'no_telepon',
        'foto',
        'pendidikan_terakhir',
        'institusi_pendidikan',
        'jurusan',
        'tahun_lulus',
        'status',
        'tanggal_masuk',
        'tanggal_keluar',
        'jenis_pegawai',
        'keahlian_khusus',
        'sertifikasi',
        'pengalaman_mengajar',
        'gaji_pokok',
        'tunjangan',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
        'tanggal_masuk' => 'date',
        'tanggal_keluar' => 'date',
        'gaji_pokok' => 'decimal:2',
        'tunjangan' => 'decimal:2',
    ];

    // Relationships
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class);
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    public function financialTransactions(): HasMany
    {
        return $this->hasMany(FinancialTransaction::class);
    }

    public function zakatPayments(): HasMany
    {
        return $this->hasMany(ZakatPayment::class, 'amil_id');
    }

    public function zakatDistributions(): HasMany
    {
        return $this->hasMany(ZakatDistribution::class, 'amil_id');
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

    // Scopes
    public function scopeAktif($query)
    {
        return $query->where('status', 'aktif');
    }

    public function scopeTetap($query)
    {
        return $query->where('jenis_pegawai', 'tetap');
    }
}
