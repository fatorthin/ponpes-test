<?php

namespace App\Filament\Resources\ZakatTypes\Pages;

use App\Filament\Resources\ZakatTypes\ZakatTypeResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditZakatType extends EditRecord
{
    protected static string $resource = ZakatTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
