<?php

namespace App\Filament\Resources\Kelas\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class KelasForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('kode_kelas')
                    ->required(),
                TextInput::make('nama_kelas')
                    ->required(),
                TextInput::make('tingkat')
                    ->required(),
                Select::make('academic_year_id')
                    ->relationship('academicYear', 'id')
                    ->required(),
                Select::make('wali_kelas_id')
                    ->relationship('waliKelas', 'id'),
                TextInput::make('kapasitas')
                    ->required()
                    ->numeric()
                    ->default(30),
                Textarea::make('deskripsi')
                    ->columnSpanFull(),
                Toggle::make('is_active')
                    ->required(),
            ]);
    }
}
