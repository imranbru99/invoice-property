<?php

namespace App\Filament\DeskWidgets;

use App\Models\InvoicePropertyRecord;
use App\Models\InvoicePropertyParty;
use App\Models\InvoicePropertyCash;
use App\Models\InvoicePropertyCrew;
use App\Models\InvoicePropertySupply;
use App\Models\InvoicePropertyDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Invoice Property', (string) InvoicePropertyRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'VND') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Invoice Property', (string) InvoicePropertyParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'VND') . ' · live party rows')->color('primary'),            Stat::make('Money · Rivertable', (string) InvoicePropertyCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'VND') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Hanoi', (string) InvoicePropertyCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'VND') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Invoice Property', (string) InvoicePropertySupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'VND') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Rivertable', (string) InvoicePropertyDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'VND') . ' · live diary rows')->color('primary'),
        ];
    }
}
