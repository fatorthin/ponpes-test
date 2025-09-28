<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ZakatDistribution extends Model
{
    use HasFactory;
    protected $fillable = [
        'kode_distribusi',
        'mustahik_id',
        'amil_id',
        'jumlah_distribusi',
        'jenis_bantuan',
        'nama_program',
        'deskripsi_program',
        'tanggal_distribusi',
        'lokasi_distribusi',
        'data_penerima',
        'jumlah_penerima',
        'keterangan_penerima',
        'catatan',
        'dokumen_pendukung',
        'foto_distribusi',
        'status',
        'verifikator_id',
        'tanggal_verifikasi',
        'catatan_verifikasi',
    ];

    protected $casts = [
        'jumlah_distribusi' => 'decimal:2',
        'tanggal_distribusi' => 'date',
        'tanggal_verifikasi' => 'datetime',
        'data_penerima' => 'array',
        'dokumen_pendukung' => 'array',
        'foto_distribusi' => 'array',
    ];

    // Relationships
    public function mustahik(): BelongsTo
    {
        return $this->belongsTo(Mustahik::class);
    }

    public function amil(): BelongsTo
    {
        return $this->belongsTo(User::class, 'amil_id');
    }

    public function verifikator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verifikator_id');
    }

    // Accessors
    public function getJenisBantuanAttribute($value)
    {
        $jenis = [
            'bantuan_langsung_tunai' => 'Bantuan Langsung Tunai (BLT)',
            'bantuan_pendidikan' => 'Bantuan Pendidikan',
            'bantuan_kesehatan' => 'Bantuan Kesehatan',
            'modal_usaha' => 'Modal Usaha',
            'bantuan_rumah' => 'Bantuan Rumah',
            'bantuan_makanan' => 'Bantuan Makanan',
            'bantuan_pakaian' => 'Bantuan Pakaian',
            'bantuan_lainnya' => 'Bantuan Lainnya',
        ];

        return $jenis[$value] ?? $value;
    }

    public function getStatusAttribute($value)
    {
        $status = [
            'direncanakan' => 'Direncanakan',
            'berlangsung' => 'Berlangsung',
            'selesai' => 'Selesai',
            'dibatalkan' => 'Dibatalkan',
        ];

        return $status[$value] ?? $value;
    }

    // Scopes
    public function scopeSelesai($query)
    {
        return $query->where('status', 'selesai');
    }

    public function scopeBerlangsung($query)
    {
        return $query->where('status', 'berlangsung');
    }

    public function scopeByMustahik($query, $mustahikId)
    {
        return $query->where('mustahik_id', $mustahikId);
    }

    public function scopeByJenisBantuan($query, $jenis)
    {
        return $query->where('jenis_bantuan', $jenis);
    }

    // Methods
    public function formatRupiah($amount)
    {
        return 'Rp ' . number_format($amount, 0, ',', '.');
    }

    public function getJumlahDistribusiFormattedAttribute()
    {
        return $this->formatRupiah($this->jumlah_distribusi);
    }
}
