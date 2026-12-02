<?php

namespace App\Filament\DeskWidgets;

use App\Models\DuaPage;
use App\Models\CircleMember;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Journal', (string) DuaPage::query()->count())
                ->description('Munajatbook')
                ->color('primary'),
            Stat::make('Households', (string) CircleMember::query()->count())
                ->description('Islam')
                ->color('success'),
        ];
    }
}
