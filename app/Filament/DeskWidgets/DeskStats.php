<?php

namespace App\Filament\DeskWidgets;

use App\Models\Ping;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Pings', (string) Ping::query()->count())
                ->description('Pingme records')
                ->color('primary'),
        ];
    }
}
