<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use Filament\Resources\Pages\CreateRecord;

class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;

    protected array $permissionIds = [];

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $this->permissionIds = collect($data['permission_ids'] ?? [])
            ->flatten()
            ->filter()
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values()
            ->toArray();

        unset($data['permission_ids']);

        return $data;
    }

    protected function afterCreate(): void
    {
        $syncData = collect($this->permissionIds)
            ->mapWithKeys(fn ($id) => [$id => ['allowed' => true]])
            ->toArray();

        $this->record->permissions()->sync($syncData);
    }
}