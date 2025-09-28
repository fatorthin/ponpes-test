<?php

namespace App\Filament\Resources\ZakatDistributions\Pages;

use App\Filament\Resources\ZakatDistributions\ZakatDistributionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListZakatDistributions extends ListRecords
{
    protected static string $resource = ZakatDistributionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
