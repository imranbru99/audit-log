<?php

namespace App\Filament\DeskWidgets;

use App\Models\AuditEvent;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Audit', (string) AuditEvent::query()->count())
                ->description('Auditline records')
                ->color('primary'),
        ];
    }
}
