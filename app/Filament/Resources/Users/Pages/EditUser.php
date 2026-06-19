<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;

    protected array $permissionIds = [];

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $grouped = $this->record
            ->permissions()
            ->wherePivot('allowed', true)
            ->with('module')
            ->get()
            ->groupBy('module_id')
            ->map(fn ($permissions) => $permissions->pluck('id')->toArray())
            ->toArray();

        $data['permission_ids'] = $grouped;

        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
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

    protected function afterSave(): void
    {
        $syncData = collect($this->permissionIds)
            ->mapWithKeys(fn ($id) => [$id => ['allowed' => true]])
            ->toArray();

        $this->record->permissions()->sync($syncData);
    }

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}