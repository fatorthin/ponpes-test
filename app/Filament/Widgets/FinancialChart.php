<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;

class FinancialChart extends ChartWidget
{
    protected ?string $heading = 'Financial Chart';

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
