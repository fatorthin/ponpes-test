<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Muzakki extends Model
{
    use HasFactory;
    protected $fillable = [
        'kode_muzakki',
        'nama_lengkap',
        'nama_panggilan',
        'jenis_kelamin',
        'tanggal_lahir',
        'tempat_lahir',
        'alamat_lengkap',
        'no_telepon',
        'email',
        'foto',
        'pekerjaan',
        'nama_perusahaan',
        'alamat_perusahaan',
        'no_telepon_perusahaan',
        'kategori',
        'status',
        'penghasilan_bulanan',
        'sumber_penghasilan',
        'catatan',
        'tanggal_daftar',
        'tanggal_terakhir_bayar',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
        'tanggal_daftar' => 'date',
        'tanggal_terakhir_bayar' => 'date',
        'penghasilan_bulanan' => 'decimal:2',
    ];

    // Relationships
    public function zakatPayments(): HasMany
    {
        return $this->hasMany(ZakatPayment::class);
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

    public function scopeIndividu($query)
    {
        return $query->where('kategori', 'individu');
    }

    public function scopePerusahaan($query)
    {
        return $query->where('kategori', 'perusahaan');
    }

    // Methods
    public function getTotalZakatAttribute()
    {
        return $this->zakatPayments()->where('status', 'lunas')->sum('total_nilai');
    }

    public function getJumlahPembayaranAttribute()
    {
        return $this->zakatPayments()->where('status', 'lunas')->count();
    }
}
