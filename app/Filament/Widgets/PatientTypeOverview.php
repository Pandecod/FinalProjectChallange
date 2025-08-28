<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\Artikel;
use App\Models\Category;

class PatientTypeOverview extends BaseWidget
{
    protected function getStats(): array
    {
        return [
             Stat::make('Total Artikel', Artikel::count()),
             Stat::make('Total Category', Category::count()),
        ];
    }
}