<?php

namespace App\Filament\DeskWidgets;

use App\Models\VendorShare;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Vendor portal', (string) VendorShare::query()->count())
                ->description('Vendorroom records')
                ->color('primary'),
        ];
    }
}
