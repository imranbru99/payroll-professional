<?php

namespace App\Filament\DeskWidgets;

use App\Models\PayrollProfessionalRecord;
use App\Models\PayrollProfessionalParty;
use App\Models\PayrollProfessionalCash;
use App\Models\PayrollProfessionalCrew;
use App\Models\PayrollProfessionalSupply;
use App\Models\PayrollProfessionalDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Payroll Professional', (string) PayrollProfessionalRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Payroll Professional', (string) PayrollProfessionalParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live party rows')->color('primary'),            Stat::make('Money · Velvetgate', (string) PayrollProfessionalCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Paris', (string) PayrollProfessionalCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Payroll Professional', (string) PayrollProfessionalSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Velvetgate', (string) PayrollProfessionalDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live diary rows')->color('primary'),
        ];
    }
}
