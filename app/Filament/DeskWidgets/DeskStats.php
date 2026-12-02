<?php

namespace App\Filament\DeskWidgets;

use App\Models\JinjaCard;
use App\Models\CircleMember;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Shrines', (string) JinjaCard::query()->count())
                ->description('Jinjashrine')
                ->color('primary'),
            Stat::make('Circle', (string) CircleMember::query()->count())
                ->description('Shinto')
                ->color('success'),
        ];
    }
}
