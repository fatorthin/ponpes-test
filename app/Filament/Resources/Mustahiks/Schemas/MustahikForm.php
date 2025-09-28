<?php

namespace App\Filament\Resources\Mustahiks\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class MustahikForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('kode_mustahik')
                    ->required(),
                TextInput::make('nama_lengkap')
                    ->required(),
                TextInput::make('nama_panggilan'),
                Select::make('jenis_kelamin')
                    ->options(['L' => 'L', 'P' => 'P'])
                    ->required(),
                DatePicker::make('tanggal_lahir'),
                TextInput::make('tempat_lahir'),
                Textarea::make('alamat_lengkap')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('no_telepon')
                    ->tel()
                    ->required(),
                TextInput::make('email')
                    ->label('Email address')
                    ->email(),
                TextInput::make('foto'),
                Select::make('status_keluarga')
                    ->options([
            'kepala_keluarga' => 'Kepala keluarga',
            'istri' => 'Istri',
            'anak' => 'Anak',
            'orang_tua' => 'Orang tua',
            'lainnya' => 'Lainnya',
        ])
                    ->default('kepala_keluarga')
                    ->required(),
                TextInput::make('jumlah_anggota_keluarga')
                    ->required()
                    ->numeric()
                    ->default(1),
                Textarea::make('data_keluarga')
                    ->columnSpanFull(),
                TextInput::make('penghasilan_bulanan')
                    ->numeric(),
                Textarea::make('sumber_penghasilan')
                    ->columnSpanFull(),
                Textarea::make('pengeluaran_bulanan')
                    ->columnSpanFull(),
                Textarea::make('aset_yang_dimiliki')
                    ->columnSpanFull(),
                Select::make('kategori_asnaf')
                    ->options([
            'fakir' => 'Fakir',
            'miskin' => 'Miskin',
            'amil' => 'Amil',
            'muallaf' => 'Muallaf',
            'riqab' => 'Riqab',
            'gharim' => 'Gharim',
            'fisabilillah' => 'Fisabilillah',
            'ibnu_sabil' => 'Ibnu sabil',
        ])
                    ->required(),
                Select::make('status_verifikasi')
                    ->options(['pending' => 'Pending', 'terverifikasi' => 'Terverifikasi', 'ditolak' => 'Ditolak'])
                    ->default('pending')
                    ->required(),
                Textarea::make('alasan_verifikasi')
                    ->columnSpanFull(),
                Select::make('verifikator_id')
                    ->relationship('verifikator', 'name'),
                DateTimePicker::make('tanggal_verifikasi'),
                Textarea::make('catatan')
                    ->columnSpanFull(),
                Textarea::make('dokumen_pendukung')
                    ->columnSpanFull(),
                DatePicker::make('tanggal_daftar')
                    ->required(),
                DatePicker::make('tanggal_terakhir_terima'),
            ]);
    }
}
