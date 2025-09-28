<?php

namespace App\Filament\Resources\ZakatPayments;

use App\Filament\Resources\ZakatPayments\Pages\CreateZakatPayment;
use App\Filament\Resources\ZakatPayments\Pages\EditZakatPayment;
use App\Filament\Resources\ZakatPayments\Pages\ListZakatPayments;
use App\Filament\Resources\ZakatPayments\Schemas\ZakatPaymentForm;
use App\Filament\Resources\ZakatPayments\Tables\ZakatPaymentsTable;
use App\Models\ZakatPayment;
use BackedEnum;
use Filament\Resources\Resource;
use UnitEnum;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ZakatPaymentResource extends Resource
{
    protected static ?string $model = ZakatPayment::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCreditCard;

    protected static ?string $recordTitleAttribute = 'ZakatPayment';

    protected static string | UnitEnum | null $navigationGroup = 'Lembaga Amil Zakat';

    public static function form(Schema $schema): Schema
    {
        return ZakatPaymentForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ZakatPaymentsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListZakatPayments::route('/'),
            'create' => CreateZakatPayment::route('/create'),
            'edit' => EditZakatPayment::route('/{record}/edit'),
        ];
    }
}
