<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\User;
use App\Notifications\SystemActivityNotification;

class AuditService
{
    public static function log(
        string $action,
        string $module,
        $record = null,
        array $old = [],
        array $new = []
    ): void {
        $log = AuditLog::create([
            'user_id' => auth()->id(),
            'action' => $action,
            'module' => $module,
            'record_type' => $record ? get_class($record) : null,
            'record_id' => $record?->id,
            'old_values' => $old,
            'new_values' => $new,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);

        $actor = auth()->user()?->name ?? 'System';
        $recordName = $record ? class_basename($record) : 'Record';

        $title = ucfirst($action) . ' ' . ucfirst($module);
        $message = "{$actor} {$action} {$recordName} #{$record?->id}";

        User::query()
            ->whereHas('role', fn ($query) => $query->where('slug', 'administrator'))
            ->get()
            ->each(fn ($admin) => $admin->notify(
                new SystemActivityNotification(
                    title: $title,
                    message: $message,
                    url: '/admin/audit-logs'
                )
            ));
    }
}