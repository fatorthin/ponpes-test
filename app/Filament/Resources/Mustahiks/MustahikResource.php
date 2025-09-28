<?php

namespace App\Filament\Resources\Mustahiks;

use App\Filament\Resources\Mustahiks\Pages\CreateMustahik;
use App\Filament\Resources\Mustahiks\Pages\EditMustahik;
use App\Filament\Resources\Mustahiks\Pages\ListMustahiks;
use App\Filament\Resources\Mustahiks\Schemas\MustahikForm;
use App\Filament\Resources\Mustahiks\Tables\MustahiksTable;
use App\Models\Mustahik;
use BackedEnum;
use Filament\Resources\Resource;
use UnitEnum;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class MustahikResource extends Resource
{
    protected static ?string $model = Mustahik::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedHandRaised;

    protected static ?string $recordTitleAttribute = 'Mustahik';

    protected static string | UnitEnum | null $navigationGroup = 'Lembaga Amil Zakat';

    public static function form(Schema $schema): Schema
    {
        return MustahikForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MustahiksTable::configure($table);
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
            'index' => ListMustahiks::route('/'),
            'create' => CreateMustahik::route('/create'),
            'edit' => EditMustahik::route('/{record}/edit'),
        ];
    }
}
