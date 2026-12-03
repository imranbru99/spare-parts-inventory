<?php

namespace App\Filament\DeskWidgets;

use App\Models\SparePartsInventoryRecord;
use App\Models\SparePartsInventoryParty;
use App\Models\SparePartsInventoryCash;
use App\Models\SparePartsInventoryCrew;
use App\Models\SparePartsInventorySupply;
use App\Models\SparePartsInventoryDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Spare Parts Inventory', (string) SparePartsInventoryRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Spare Parts Inventory', (string) SparePartsInventoryParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live party rows')->color('primary'),            Stat::make('Money · Lumenforge', (string) SparePartsInventoryCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Amsterdam', (string) SparePartsInventoryCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Spare Parts Inventory', (string) SparePartsInventorySupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Lumenforge', (string) SparePartsInventoryDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live diary rows')->color('primary'),
        ];
    }
}
