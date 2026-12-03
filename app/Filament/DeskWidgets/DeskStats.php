<?php

namespace App\Filament\DeskWidgets;

use App\Models\ApprovalWorkflowConstructionRecord;
use App\Models\ApprovalWorkflowConstructionParty;
use App\Models\ApprovalWorkflowConstructionCash;
use App\Models\ApprovalWorkflowConstructionCrew;
use App\Models\ApprovalWorkflowConstructionSupply;
use App\Models\ApprovalWorkflowConstructionDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Approval Workflow Construction', (string) ApprovalWorkflowConstructionRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'QAR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Approval Workflow Construction', (string) ApprovalWorkflowConstructionParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'QAR') . ' · live party rows')->color('primary'),            Stat::make('Money · Copperyard', (string) ApprovalWorkflowConstructionCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'QAR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Doha', (string) ApprovalWorkflowConstructionCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'QAR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Approval Workflow Construction', (string) ApprovalWorkflowConstructionSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'QAR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Copperyard', (string) ApprovalWorkflowConstructionDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'QAR') . ' · live diary rows')->color('primary'),
        ];
    }
}
