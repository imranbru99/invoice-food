<?php

namespace App\Filament\DeskWidgets;

use App\Models\InvoiceFoodRecord;
use App\Models\InvoiceFoodParty;
use App\Models\InvoiceFoodCash;
use App\Models\InvoiceFoodCrew;
use App\Models\InvoiceFoodSupply;
use App\Models\InvoiceFoodDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Invoice Food', (string) InvoiceFoodRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'AUD') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Invoice Food', (string) InvoiceFoodParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'AUD') . ' · live party rows')->color('primary'),            Stat::make('Money · Keeldesk', (string) InvoiceFoodCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'AUD') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Sydney', (string) InvoiceFoodCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'AUD') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Invoice Food', (string) InvoiceFoodSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'AUD') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Keeldesk', (string) InvoiceFoodDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'AUD') . ' · live diary rows')->color('primary'),
        ];
    }
}
