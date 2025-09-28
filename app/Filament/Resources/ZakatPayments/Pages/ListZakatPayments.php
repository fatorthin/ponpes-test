<?php

namespace App\Filament\Resources\ZakatPayments\Pages;

use App\Filament\Resources\ZakatPayments\ZakatPaymentResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListZakatPayments extends ListRecords
{
    protected static string $resource = ZakatPaymentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
