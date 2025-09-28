<?php

namespace App\Filament\Resources\Muzakkis\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class MuzakkiForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('kode_muzakki')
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
                TextInput::make('pekerjaan'),
                TextInput::make('nama_perusahaan'),
                Textarea::make('alamat_perusahaan')
                    ->columnSpanFull(),
                TextInput::make('no_telepon_perusahaan')
                    ->tel(),
                Select::make('kategori')
                    ->options([
            'individu' => 'Individu',
            'perusahaan' => 'Perusahaan',
            'instansi' => 'Instansi',
            'yayasan' => 'Yayasan',
        ])
                    ->default('individu')
                    ->required(),
                Select::make('status')
                    ->options(['aktif' => 'Aktif', 'tidak_aktif' => 'Tidak aktif', 'blacklist' => 'Blacklist'])
                    ->default('aktif')
                    ->required(),
                TextInput::make('penghasilan_bulanan')
                    ->numeric(),
                Textarea::make('sumber_penghasilan')
                    ->columnSpanFull(),
                Textarea::make('catatan')
                    ->columnSpanFull(),
                DatePicker::make('tanggal_daftar')
                    ->required(),
                DatePicker::make('tanggal_terakhir_bayar'),
            ]);
    }
}
