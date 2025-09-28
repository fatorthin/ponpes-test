<?php

namespace App\Filament\Resources\ZakatDistributions\Pages;

use App\Filament\Resources\ZakatDistributions\ZakatDistributionResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditZakatDistribution extends EditRecord
{
    protected static string $resource = ZakatDistributionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
