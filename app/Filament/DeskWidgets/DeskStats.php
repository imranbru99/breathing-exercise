<?php

namespace App\Filament\DeskWidgets;

use App\Models\BreathRound;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Breath', (string) BreathRound::query()->count())
                ->description('Breathcount records')
                ->color('primary'),
        ];
    }
}
