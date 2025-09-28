<?php

namespace App\Filament\Resources\ZakatTypes\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ZakatTypeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('kode_jenis')
                    ->required(),
                TextInput::make('nama_jenis')
                    ->required(),
                Textarea::make('deskripsi')
                    ->columnSpanFull(),
                Select::make('kategori')
                    ->options([
            'zakat_fitrah' => 'Zakat fitrah',
            'zakat_mal' => 'Zakat mal',
            'zakat_profesi' => 'Zakat profesi',
            'zakat_perdagangan' => 'Zakat perdagangan',
            'zakat_pertanian' => 'Zakat pertanian',
            'zakat_ternak' => 'Zakat ternak',
            'zakat_emas_perak' => 'Zakat emas perak',
            'zakat_investasi' => 'Zakat investasi',
        ])
                    ->required(),
                TextInput::make('nisab_emas')
                    ->numeric(),
                TextInput::make('nisab_perak')
                    ->numeric(),
                TextInput::make('nisab_uang')
                    ->numeric(),
                TextInput::make('persentase_zakat')
                    ->required()
                    ->numeric()
                    ->default(2.5),
                Textarea::make('cara_perhitungan')
                    ->columnSpanFull(),
                Textarea::make('syarat_wajib')
                    ->columnSpanFull(),
                Toggle::make('is_active')
                    ->required(),
                TextInput::make('urutan')
                    ->required()
                    ->numeric()
                    ->default(0),
            ]);
    }
}
