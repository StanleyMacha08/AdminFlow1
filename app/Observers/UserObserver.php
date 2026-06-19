<?php

namespace App\Observers;

use App\Models\User;
use App\Services\AuditService;

class UserObserver
{
    public function created(User $user): void
    {
        AuditService::log(
            action: 'created',
            module: 'users',
            record: $user,
            new: $user->toArray()
        );
    }

    public function updated(User $user): void
    {
        AuditService::log(
            action: 'updated',
            module: 'users',
            record: $user,
            old: $user->getOriginal(),
            new: $user->getChanges()
        );
    }

    public function deleted(User $user): void
    {
        AuditService::log(
            action: 'deleted',
            module: 'users',
            record: $user,
            old: $user->toArray()
        );
    }
}