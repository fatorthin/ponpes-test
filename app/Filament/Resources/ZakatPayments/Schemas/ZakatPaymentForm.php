<?php

namespace App\Filament\Resources\ZakatPayments\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class ZakatPaymentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('kode_pembayaran')
                    ->required(),
                Select::make('muzakki_id')
                    ->relationship('muzakki', 'id')
                    ->required(),
                Select::make('zakat_type_id')
                    ->relationship('zakatType', 'id')
                    ->required(),
                Select::make('amil_id')
                    ->relationship('amil', 'name')
                    ->required(),
                TextInput::make('jumlah_zakat')
                    ->required()
                    ->numeric(),
                Select::make('satuan')
                    ->options(['kg' => 'Kg', 'gram' => 'Gram', 'rupiah' => 'Rupiah', 'ekor' => 'Ekor'])
                    ->default('rupiah')
                    ->required(),
                TextInput::make('nilai_satuan')
                    ->numeric(),
                TextInput::make('total_nilai')
                    ->required()
                    ->numeric(),
                TextInput::make('nilai_harta')
                    ->numeric(),
                TextInput::make('nisab_harta')
                    ->numeric(),
                Textarea::make('detail_harta')
                    ->columnSpanFull(),
                Select::make('metode_pembayaran')
                    ->options(['tunai' => 'Tunai', 'transfer' => 'Transfer', 'ewallet' => 'Ewallet', 'qris' => 'Qris'])
                    ->default('tunai')
                    ->required(),
                TextInput::make('no_rekening'),
                TextInput::make('nama_bank'),
                TextInput::make('bukti_pembayaran'),
                Select::make('status')
                    ->options(['pending' => 'Pending', 'lunas' => 'Lunas', 'gagal' => 'Gagal', 'dibatalkan' => 'Dibatalkan'])
                    ->default('pending')
                    ->required(),
                Textarea::make('catatan')
                    ->columnSpanFull(),
                DateTimePicker::make('tanggal_pembayaran'),
                DateTimePicker::make('tanggal_konfirmasi'),
                TextInput::make('tahun_hijriah'),
                TextInput::make('bulan_hijriah'),
                Textarea::make('doa_muzakki')
                    ->columnSpanFull(),
            ]);
    }
}
