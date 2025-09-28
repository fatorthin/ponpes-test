<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;

class ZakatChart extends ChartWidget
{
    protected ?string $heading = 'Zakat Chart';

    protected function getData(): array
    {
        return [
            //
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
