<?php

namespace App\Filament\Resources\ZakatPayments\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ZakatPaymentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('kode_pembayaran')
                    ->searchable(),
                TextColumn::make('muzakki.id')
                    ->searchable(),
                TextColumn::make('zakatType.id')
                    ->searchable(),
                TextColumn::make('amil.name')
                    ->searchable(),
                TextColumn::make('jumlah_zakat')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('satuan')
                    ->badge(),
                TextColumn::make('nilai_satuan')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('total_nilai')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('nilai_harta')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('nisab_harta')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('metode_pembayaran')
                    ->badge(),
                TextColumn::make('no_rekening')
                    ->searchable(),
                TextColumn::make('nama_bank')
                    ->searchable(),
                TextColumn::make('bukti_pembayaran')
                    ->searchable(),
                TextColumn::make('status')
                    ->badge(),
                TextColumn::make('tanggal_pembayaran')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('tanggal_konfirmasi')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('tahun_hijriah')
                    ->searchable(),
                TextColumn::make('bulan_hijriah')
                    ->searchable(),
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
