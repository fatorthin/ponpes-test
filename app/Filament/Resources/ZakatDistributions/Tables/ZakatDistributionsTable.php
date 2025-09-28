<?php

namespace App\Filament\Resources\ZakatDistributions\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ZakatDistributionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('kode_distribusi')
                    ->searchable(),
                TextColumn::make('mustahik.id')
                    ->searchable(),
                TextColumn::make('amil.name')
                    ->searchable(),
                TextColumn::make('jumlah_distribusi')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('jenis_bantuan')
                    ->badge(),
                TextColumn::make('nama_program')
                    ->searchable(),
                TextColumn::make('tanggal_distribusi')
                    ->date()
                    ->sortable(),
                TextColumn::make('lokasi_distribusi')
                    ->searchable(),
                TextColumn::make('jumlah_penerima')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('status')
                    ->badge(),
                TextColumn::make('verifikator.name')
                    ->searchable(),
                TextColumn::make('tanggal_verifikasi')
                    ->dateTime()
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
