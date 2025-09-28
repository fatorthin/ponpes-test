<?php

namespace App\Filament\Resources\ZakatDistributions\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class ZakatDistributionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('kode_distribusi')
                    ->required(),
                Select::make('mustahik_id')
                    ->relationship('mustahik', 'id')
                    ->required(),
                Select::make('amil_id')
                    ->relationship('amil', 'name')
                    ->required(),
                TextInput::make('jumlah_distribusi')
                    ->required()
                    ->numeric(),
                Select::make('jenis_bantuan')
                    ->options([
            'bantuan_langsung_tunai' => 'Bantuan langsung tunai',
            'bantuan_pendidikan' => 'Bantuan pendidikan',
            'bantuan_kesehatan' => 'Bantuan kesehatan',
            'modal_usaha' => 'Modal usaha',
            'bantuan_rumah' => 'Bantuan rumah',
            'bantuan_makanan' => 'Bantuan makanan',
            'bantuan_pakaian' => 'Bantuan pakaian',
            'bantuan_lainnya' => 'Bantuan lainnya',
        ])
                    ->required(),
                TextInput::make('nama_program'),
                Textarea::make('deskripsi_program')
                    ->columnSpanFull(),
                DatePicker::make('tanggal_distribusi')
                    ->required(),
                TextInput::make('lokasi_distribusi'),
                Textarea::make('data_penerima')
                    ->columnSpanFull(),
                TextInput::make('jumlah_penerima')
                    ->required()
                    ->numeric()
                    ->default(1),
                Textarea::make('keterangan_penerima')
                    ->columnSpanFull(),
                Textarea::make('catatan')
                    ->columnSpanFull(),
                Textarea::make('dokumen_pendukung')
                    ->columnSpanFull(),
                Textarea::make('foto_distribusi')
                    ->columnSpanFull(),
                Select::make('status')
                    ->options([
            'direncanakan' => 'Direncanakan',
            'berlangsung' => 'Berlangsung',
            'selesai' => 'Selesai',
            'dibatalkan' => 'Dibatalkan',
        ])
                    ->default('direncanakan')
                    ->required(),
                Select::make('verifikator_id')
                    ->relationship('verifikator', 'name'),
                DateTimePicker::make('tanggal_verifikasi'),
                Textarea::make('catatan_verifikasi')
                    ->columnSpanFull(),
            ]);
    }
}
