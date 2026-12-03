<?php

namespace App\Filament\DeskWidgets;

use App\Models\UserRolesClinicRecord;
use App\Models\UserRolesClinicParty;
use App\Models\UserRolesClinicCash;
use App\Models\UserRolesClinicCrew;
use App\Models\UserRolesClinicSupply;
use App\Models\UserRolesClinicDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('User Roles Clinic', (string) UserRolesClinicRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'PKR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · User Roles Clinic', (string) UserRolesClinicParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'PKR') . ' · live party rows')->color('primary'),            Stat::make('Money · Swiftandco', (string) UserRolesClinicCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'PKR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Karachi', (string) UserRolesClinicCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'PKR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · User Roles Clinic', (string) UserRolesClinicSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'PKR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Swiftandco', (string) UserRolesClinicDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'PKR') . ' · live diary rows')->color('primary'),
        ];
    }
}
