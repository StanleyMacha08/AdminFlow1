<?php

namespace App\Filament\Resources\Roles\Pages;

use App\Filament\Resources\Roles\RoleResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditRole extends EditRecord
{
    protected static string $resource = RoleResource::class;

    protected array $permissionIds = [];

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $grouped = $this->record
            ->permissions()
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
        $this->record->permissions()->sync($this->permissionIds);
    }

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}