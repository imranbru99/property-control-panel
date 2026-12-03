<?php

namespace App\Filament\DeskWidgets;

use App\Models\PropertyControlPanelRecord;
use App\Models\PropertyControlPanelParty;
use App\Models\PropertyControlPanelCash;
use App\Models\PropertyControlPanelCrew;
use App\Models\PropertyControlPanelSupply;
use App\Models\PropertyControlPanelDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Property Control Panel', (string) PropertyControlPanelRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Property Control Panel', (string) PropertyControlPanelParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live party rows')->color('primary'),            Stat::make('Money · Grovetable', (string) PropertyControlPanelCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Rome', (string) PropertyControlPanelCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Property Control Panel', (string) PropertyControlPanelSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Grovetable', (string) PropertyControlPanelDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live diary rows')->color('primary'),
        ];
    }
}
