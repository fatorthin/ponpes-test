<?php

namespace App\Filament\Resources\Mustahiks\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class MustahiksTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('kode_mustahik')
                    ->searchable(),
                TextColumn::make('nama_lengkap')
                    ->searchable(),
                TextColumn::make('nama_panggilan')
                    ->searchable(),
                TextColumn::make('jenis_kelamin')
                    ->badge(),
                TextColumn::make('tanggal_lahir')
                    ->date()
                    ->sortable(),
                TextColumn::make('tempat_lahir')
                    ->searchable(),
                TextColumn::make('no_telepon')
                    ->searchable(),
                TextColumn::make('email')
                    ->label('Email address')
                    ->searchable(),
                TextColumn::make('foto')
                    ->searchable(),
                TextColumn::make('status_keluarga')
                    ->badge(),
                TextColumn::make('jumlah_anggota_keluarga')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('penghasilan_bulanan')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('kategori_asnaf')
                    ->badge(),
                TextColumn::make('status_verifikasi')
                    ->badge(),
                TextColumn::make('verifikator.name')
                    ->searchable(),
                TextColumn::make('tanggal_verifikasi')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('tanggal_daftar')
                    ->date()
                    ->sortable(),
                TextColumn::make('tanggal_terakhir_terima')
                    ->date()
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
