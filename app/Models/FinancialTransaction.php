<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FinancialTransaction extends Model
{
    use HasFactory;
    protected $fillable = [
        'kode_transaksi',
        'jenis_transaksi',
        'kategori',
        'jumlah',
        'deskripsi',
        'tanggal_transaksi',
        'metode_pembayaran',
        'santri_id',
        'ustadz_id',
        'input_by',
        'catatan',
        'bukti_transaksi',
        'status',
    ];

    protected $casts = [
        'jumlah' => 'decimal:2',
        'tanggal_transaksi' => 'date',
    ];

    // Relationships
    public function santri(): BelongsTo
    {
        return $this->belongsTo(Santri::class);
    }

    public function ustadz(): BelongsTo
    {
        return $this->belongsTo(Ustadz::class);
    }

    public function inputBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'input_by');
    }

    // Accessors
    public function getJenisTransaksiAttribute($value)
    {
        $jenis = [
            'masuk' => 'Pemasukan',
            'keluar' => 'Pengeluaran',
        ];

        return $jenis[$value] ?? $value;
    }

    public function getKategoriAttribute($value)
    {
        $kategori = [
            'spp' => 'SPP',
            'uang_pangkal' => 'Uang Pangkal',
            'uang_makan' => 'Uang Makan',
            'uang_asrama' => 'Uang Asrama',
            'gaji_ustadz' => 'Gaji Ustadz',
            'operasional' => 'Operasional',
            'maintenance' => 'Maintenance',
            'listrik' => 'Listrik',
            'air' => 'Air',
            'telepon' => 'Telepon',
            'internet' => 'Internet',
            'lainnya' => 'Lainnya',
        ];

        return $kategori[$value] ?? $value;
    }

    public function getStatusAttribute($value)
    {
        $status = [
            'pending' => 'Menunggu Konfirmasi',
            'confirmed' => 'Dikonfirmasi',
            'cancelled' => 'Dibatalkan',
        ];

        return $status[$value] ?? $value;
    }

    // Scopes
    public function scopeMasuk($query)
    {
        return $query->where('jenis_transaksi', 'masuk');
    }

    public function scopeKeluar($query)
    {
        return $query->where('jenis_transaksi', 'keluar');
    }

    public function scopeConfirmed($query)
    {
        return $query->where('status', 'confirmed');
    }

    public function scopeByKategori($query, $kategori)
    {
        return $query->where('kategori', $kategori);
    }

    public function scopeByBulan($query, $bulan, $tahun)
    {
        return $query->whereMonth('tanggal_transaksi', $bulan)
            ->whereYear('tanggal_transaksi', $tahun);
    }

    // Methods
    public function formatRupiah($amount)
    {
        return 'Rp ' . number_format($amount, 0, ',', '.');
    }

    public function getJumlahFormattedAttribute()
    {
        return $this->formatRupiah($this->jumlah);
    }
}
