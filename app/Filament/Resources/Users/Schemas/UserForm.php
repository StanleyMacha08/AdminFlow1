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
                            ->options(
                                $module->permissions
                                    ->pluck('name', 'id')
                                    ->toArray()
                            )
                            ->columns(2)
                            ->bulkToggleable()
                            ->dehydrated(true),
                    ]);
            })
            ->toArray();

        return $schema->components([
            Section::make('User Details')
                ->schema([
                    TextInput::make('name')
                        ->required()
                        ->maxLength(255),

                    TextInput::make('username')
                        ->maxLength(255)
                        ->unique(ignoreRecord: true),

                    TextInput::make('email')
                        ->label('Email address')
                        ->email()
                        ->required()
                        ->maxLength(255)
                        ->unique(ignoreRecord: true),

                    TextInput::make('password')
                        ->password()
                        ->required(fn (string $operation): bool => $operation === 'create')
                        ->dehydrated(fn (?string $state): bool => filled($state))
                        ->maxLength(255),

                    Select::make('role_id')
                        ->label('Role')
                        ->options(fn () => Role::query()
                            ->where('is_active', true)
                            ->orderBy('name')
                            ->pluck('name', 'id')
                            ->toArray())
                        ->searchable()
                        ->preload(),

                    Toggle::make('is_active')
                        ->default(true)
                        ->required(),
                ])
                ->columns(2),

            Section::make('Direct Permissions')
                ->schema($permissionSections)
                ->columns(1),
        ]);
    }
}
