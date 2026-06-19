<?php

namespace App\Filament\Resources\Roles\Schemas;

use App\Models\Module;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class RoleForm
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
            Section::make('Role Details')
                ->schema([
                    TextInput::make('name')
                        ->required()
                        ->live(onBlur: true)
                        ->afterStateUpdated(
                            fn ($state, callable $set) => $set('slug', Str::slug($state))
                        ),

                    TextInput::make('slug')
                        ->required(),

                    Textarea::make('description')
                        ->columnSpanFull(),

                    Toggle::make('is_active')
                        ->default(true),
                ])
                ->columns(2),

            Section::make('Permissions')
                ->schema($permissionSections)
                ->columns(1),
        ]);
    }
}