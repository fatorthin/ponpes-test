<?php

namespace App\Filament\Resources\Subjects\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class SubjectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('kode_mapel')
                    ->required(),
                TextInput::make('nama_mapel')
                    ->required(),
                Textarea::make('deskripsi')
                    ->columnSpanFull(),
                Select::make('kategori')
                    ->options([
            'agama' => 'Agama',
            'bahasa_arab' => 'Bahasa arab',
            'bahasa_inggris' => 'Bahasa inggris',
            'umum' => 'Umum',
            'keterampilan' => 'Keterampilan',
            'ekstrakurikuler' => 'Ekstrakurikuler',
        ])
                    ->required(),
                TextInput::make('jam_pelajaran')
                    ->required()
                    ->numeric(),
                Toggle::make('is_active')
                    ->required(),
            ]);
    }
}
