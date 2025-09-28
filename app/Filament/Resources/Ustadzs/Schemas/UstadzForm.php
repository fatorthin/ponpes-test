<?php

namespace App\Filament\Resources\Ustadzs\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class UstadzForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_id')
                    ->relationship('user', 'name')
                    ->required(),
                TextInput::make('nip')
                    ->required(),
                TextInput::make('nama_lengkap')
                    ->required(),
                TextInput::make('nama_panggilan'),
                Select::make('jenis_kelamin')
                    ->options(['L' => 'L', 'P' => 'P'])
                    ->required(),
                DatePicker::make('tanggal_lahir')
                    ->required(),
                TextInput::make('tempat_lahir')
                    ->required(),
                Textarea::make('alamat_lengkap')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('no_telepon')
                    ->tel()
                    ->required(),
                TextInput::make('foto'),
                TextInput::make('pendidikan_terakhir')
                    ->required(),
                TextInput::make('institusi_pendidikan')
                    ->required(),
                TextInput::make('jurusan'),
                TextInput::make('tahun_lulus')
                    ->required(),
                Select::make('status')
                    ->options(['aktif' => 'Aktif', 'tidak_aktif' => 'Tidak aktif', 'pensiun' => 'Pensiun'])
                    ->default('aktif')
                    ->required(),
                DatePicker::make('tanggal_masuk')
                    ->required(),
                DatePicker::make('tanggal_keluar'),
                Select::make('jenis_pegawai')
                    ->options(['tetap' => 'Tetap', 'honorer' => 'Honorer', 'guru_bantu' => 'Guru bantu'])
                    ->default('honorer')
                    ->required(),
                Textarea::make('keahlian_khusus')
                    ->columnSpanFull(),
                Textarea::make('sertifikasi')
                    ->columnSpanFull(),
                Textarea::make('pengalaman_mengajar')
                    ->columnSpanFull(),
                TextInput::make('gaji_pokok')
                    ->required()
                    ->numeric()
                    ->default(0.0),
                TextInput::make('tunjangan')
                    ->required()
                    ->numeric()
                    ->default(0.0),
            ]);
    }
}
