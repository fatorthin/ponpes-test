<?php

namespace App\Filament\Resources\ZakatPayments\Pages;

use App\Filament\Resources\ZakatPayments\ZakatPaymentResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditZakatPayment extends EditRecord
{
    protected static string $resource = ZakatPaymentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
