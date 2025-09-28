<?php

namespace App\Filament\Resources\ZakatTypes\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ZakatTypesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('kode_jenis')
                    ->searchable(),
                TextColumn::make('nama_jenis')
                    ->searchable(),
                TextColumn::make('kategori')
                    ->badge(),
                TextColumn::make('nisab_emas')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('nisab_perak')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('nisab_uang')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('persentase_zakat')
                    ->numeric()
                    ->sortable(),
                IconColumn::make('is_active')
                    ->boolean(),
                TextColumn::make('urutan')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
