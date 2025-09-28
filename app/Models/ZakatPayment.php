<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ZakatPayment extends Model
{
    use HasFactory;
    protected $fillable = [
        'kode_pembayaran',
        'muzakki_id',
        'zakat_type_id',
        'amil_id',
        'jumlah_zakat',
        'satuan',
        'nilai_satuan',
        'total_nilai',
        'nilai_harta',
        'nisab_harta',
        'detail_harta',
        'metode_pembayaran',
        'no_rekening',
        'nama_bank',
        'bukti_pembayaran',
        'status',
        'catatan',
        'tanggal_pembayaran',
        'tanggal_konfirmasi',
        'tahun_hijriah',
        'bulan_hijriah',
        'doa_muzakki',
    ];

    protected $casts = [
        'jumlah_zakat' => 'decimal:2',
        'nilai_satuan' => 'decimal:2',
        'total_nilai' => 'decimal:2',
        'nilai_harta' => 'decimal:2',
        'nisab_harta' => 'decimal:2',
        'detail_harta' => 'array',
        'tanggal_pembayaran' => 'datetime',
        'tanggal_konfirmasi' => 'datetime',
    ];

    // Relationships
    public function muzakki(): BelongsTo
    {
        return $this->belongsTo(Muzakki::class);
    }

    public function zakatType(): BelongsTo
    {
        return $this->belongsTo(ZakatType::class);
    }

    public function amil(): BelongsTo
    {
        return $this->belongsTo(User::class, 'amil_id');
    }

    // Accessors
    public function getStatusAttribute($value)
    {
        $status = [
            'pending' => 'Menunggu Konfirmasi',
            'lunas' => 'Lunas',
            'gagal' => 'Gagal',
            'dibatalkan' => 'Dibatalkan',
        ];

        return $status[$value] ?? $value;
    }

    public function getMetodePembayaranAttribute($value)
    {
        $metode = [
            'tunai' => 'Tunai',
            'transfer' => 'Transfer Bank',
            'ewallet' => 'E-Wallet',
            'qris' => 'QRIS',
        ];

        return $metode[$value] ?? $value;
    }

    // Scopes
    public function scopeLunas($query)
    {
        return $query->where('status', 'lunas');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeByMuzakki($query, $muzakkiId)
    {
        return $query->where('muzakki_id', $muzakkiId);
    }

    public function scopeByZakatType($query, $zakatTypeId)
    {
        return $query->where('zakat_type_id', $zakatTypeId);
    }

    // Methods
    public function formatRupiah($amount)
    {
        return 'Rp ' . number_format($amount, 0, ',', '.');
    }

    public function getTotalNilaiFormattedAttribute()
    {
        return $this->formatRupiah($this->total_nilai);
    }
}
