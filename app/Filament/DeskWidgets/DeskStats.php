<?php

namespace App\Filament\DeskWidgets;

use App\Models\PropertyReportRecord;
use App\Models\PropertyReportParty;
use App\Models\PropertyReportCash;
use App\Models\PropertyReportCrew;
use App\Models\PropertyReportSupply;
use App\Models\PropertyReportDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Property Report', (string) PropertyReportRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'LKR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Property Report', (string) PropertyReportParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'LKR') . ' · live party rows')->color('primary'),            Stat::make('Money · Metrotable', (string) PropertyReportCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'LKR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Colombo', (string) PropertyReportCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'LKR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Property Report', (string) PropertyReportSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'LKR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Metrotable', (string) PropertyReportDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'LKR') . ' · live diary rows')->color('primary'),
        ];
    }
}
