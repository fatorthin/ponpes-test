<?php

namespace App\Filament\Resources\FinancialTransactions\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class FinancialTransactionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('kode_transaksi')
                    ->required(),
                Select::make('jenis_transaksi')
                    ->options(['masuk' => 'Masuk', 'keluar' => 'Keluar'])
                    ->required(),
                Select::make('kategori')
                    ->options([
                        'spp' => 'Spp',
                        'uang_pangkal' => 'Uang pangkal',
                        'uang_makan' => 'Uang makan',
                        'uang_asrama' => 'Uang asrama',
                        'gaji_ustadz' => 'Gaji ustadz',
                        'operasional' => 'Operasional',
                        'maintenance' => 'Maintenance',
                        'listrik' => 'Listrik',
                        'air' => 'Air',
                        'telepon' => 'Telepon',
                        'internet' => 'Internet',
                        'lainnya' => 'Lainnya',
                    ])
                    ->required(),
                TextInput::make('jumlah')
                    ->required()
                    ->numeric(),
                Textarea::make('deskripsi')
                    ->required()
                    ->columnSpanFull(),
                DatePicker::make('tanggal_transaksi')
                    ->required(),
                TextInput::make('metode_pembayaran'),
                Select::make('santri_id')
                    ->relationship('santri', 'nama_lengkap'),
                Select::make('ustadz_id')
                    ->relationship('ustadz', 'nama_lengkap'),
                Hidden::make('input_by')
                    ->default(auth()->id())
                    ->required(),
                Textarea::make('catatan')
                    ->columnSpanFull(),
                TextInput::make('bukti_transaksi'),
                Select::make('status')
                    ->options(['pending' => 'Pending', 'confirmed' => 'Confirmed', 'cancelled' => 'Cancelled'])
                    ->default('confirmed')
                    ->required(),
            ]);
    }
}
