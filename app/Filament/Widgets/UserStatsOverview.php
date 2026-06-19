<?php

namespace App\Filament\Widgets;

use App\Models\Module;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use App\Models\AuditLog;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class UserStatsOverview extends StatsOverviewWidget
{
    protected int|string|array $columnSpan = 'full';

    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        return [
            Stat::make('Total Users', User::count())
                ->description('Registered accounts')
                ->descriptionIcon('heroicon-m-users')
                ->color('success'),

            Stat::make('Active Users', User::where('is_active', true)->count())
                ->description('Enabled accounts')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success'),

            Stat::make('Roles', Role::count())
                ->description('Access groups')
                ->descriptionIcon('heroicon-m-shield-check')
                ->color('warning'),

            Stat::make('Permissions', Permission::count())
                ->description('System capabilities')
                ->descriptionIcon('heroicon-m-lock-closed')
                ->color('info'),

            Stat::make('Modules', Module::count())
                ->description('System modules')
                ->descriptionIcon('heroicon-m-squares-2x2')
                ->color('gray'),
            Stat::make('Audit Logs', AuditLog::count())
                ->description('Recorded activities')
                ->descriptionIcon('heroicon-m-document-text')
                ->color('danger'),
        ];
    }
}
