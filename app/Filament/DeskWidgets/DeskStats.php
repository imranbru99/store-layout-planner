<?php

namespace App\Filament\DeskWidgets;

use App\Models\StoreLayoutPlannerRecord;
use App\Models\StoreLayoutPlannerParty;
use App\Models\StoreLayoutPlannerCash;
use App\Models\StoreLayoutPlannerCrew;
use App\Models\StoreLayoutPlannerSupply;
use App\Models\StoreLayoutPlannerDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Store Layout Planner', (string) StoreLayoutPlannerRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'AUD') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Store Layout Planner', (string) StoreLayoutPlannerParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'AUD') . ' · live party rows')->color('primary'),            Stat::make('Money · Sablelane', (string) StoreLayoutPlannerCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'AUD') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Sydney', (string) StoreLayoutPlannerCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'AUD') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Store Layout Planner', (string) StoreLayoutPlannerSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'AUD') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Sablelane', (string) StoreLayoutPlannerDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'AUD') . ' · live diary rows')->color('primary'),
        ];
    }
}
