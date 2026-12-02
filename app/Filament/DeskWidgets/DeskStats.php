<?php

namespace App\Filament\DeskWidgets;

use App\Models\DailyGoal;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Goals', (string) DailyGoal::query()->count())
                ->description('Threegoals records')
                ->color('primary'),
        ];
    }
}
