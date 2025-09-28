<?php

namespace App\Filament\Resources\ZakatDistributions;

use App\Filament\Resources\ZakatDistributions\Pages\CreateZakatDistribution;
use App\Filament\Resources\ZakatDistributions\Pages\EditZakatDistribution;
use App\Filament\Resources\ZakatDistributions\Pages\ListZakatDistributions;
use App\Filament\Resources\ZakatDistributions\Schemas\ZakatDistributionForm;
use App\Filament\Resources\ZakatDistributions\Tables\ZakatDistributionsTable;
use App\Models\ZakatDistribution;
use BackedEnum;
use Filament\Resources\Resource;
use UnitEnum;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ZakatDistributionResource extends Resource
{
    protected static ?string $model = ZakatDistribution::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedGift;

    protected static ?string $recordTitleAttribute = 'ZakatDistribution';

    protected static string | UnitEnum | null $navigationGroup = 'Lembaga Amil Zakat';

    public static function form(Schema $schema): Schema
    {
        return ZakatDistributionForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ZakatDistributionsTable::configure($table);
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
            'index' => ListZakatDistributions::route('/'),
            'create' => CreateZakatDistribution::route('/create'),
            'edit' => EditZakatDistribution::route('/{record}/edit'),
        ];
    }
}
