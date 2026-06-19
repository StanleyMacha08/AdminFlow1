<?php

namespace App\Filament\Resources\Users\Schemas;

use App\Models\Module;
use App\Models\Role;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        $permissionSections = Module::query()
            ->with('permissions')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get()
            ->map(function ($module) {
                return Section::make($module->name)
                    ->schema([
                        CheckboxList::make("permission_ids.{$module->id}")
                            ->label('')
                            ->options($module->permissions->pluck('name', 'id')->toArray())
                            ->columns(2)
                            ->bulkToggleable()
                            ->dehydrated(true),
                    ]);
            })
            ->toArray();

        return $schema->components([
            Section::make('User Information')
                ->schema([
                    TextInput::make('name')->required(),
                    TextInput::make('username')->unique(ignoreRecord: true),
                    TextInput::make('email')->email()->required()->unique(ignoreRecord: true),
                    TextInput::make('password')->password()->dehydrated(fn ($state) => filled($state)),
                    Toggle::make('is_active')->default(true),
                ])
                ->columns(2),

            Section::make('Access Control')
                ->schema([
                    Select::make('role_id')
                        ->label('Role')
                        ->options(Role::where('is_active', true)->pluck('name', 'id'))
                        ->searchable()
                        ->preload(),
                ]),

            Section::make('User Permissions')
                ->schema($permissionSections),
        ]);
    }
}