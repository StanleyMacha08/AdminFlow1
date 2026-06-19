<?php

namespace App\Traits;

trait HasAuthorization
{
    public static function canViewAny(): bool
    {
        return auth()->user()?->hasPermission(static::$permissionPrefix . '.view') ?? false;
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->hasPermission(static::$permissionPrefix . '.create') ?? false;
    }

    public static function canEdit($record): bool
    {
        return auth()->user()?->hasPermission(static::$permissionPrefix . '.update') ?? false;
    }

    public static function canDelete($record): bool
    {
        return auth()->user()?->hasPermission(static::$permissionPrefix . '.delete') ?? false;
    }

    public static function shouldRegisterNavigation(): bool
    {
        return auth()->user()?->hasPermission(static::$permissionPrefix . '.view') ?? false;
    }
}