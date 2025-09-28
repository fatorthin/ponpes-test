<?php

namespace App\Filament\Resources\ZakatTypes;

use App\Filament\Resources\ZakatTypes\Pages\CreateZakatType;
use App\Filament\Resources\ZakatTypes\Pages\EditZakatType;
use App\Filament\Resources\ZakatTypes\Pages\ListZakatTypes;
use App\Filament\Resources\ZakatTypes\Schemas\ZakatTypeForm;
use App\Filament\Resources\ZakatTypes\Tables\ZakatTypesTable;
use App\Models\ZakatType;
use BackedEnum;
use Filament\Resources\Resource;
use UnitEnum;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ZakatTypeResource extends Resource
{
    protected static ?string $model = ZakatType::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTag;

    protected static ?string $recordTitleAttribute = 'ZakatType';

    protected static string | UnitEnum | null $navigationGroup = 'Lembaga Amil Zakat';

    public static function form(Schema $schema): Schema
    {
        return ZakatTypeForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ZakatTypesTable::configure($table);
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
            'index' => ListZakatTypes::route('/'),
            'create' => CreateZakatType::route('/create'),
            'edit' => EditZakatType::route('/{record}/edit'),
        ];
    }
}
