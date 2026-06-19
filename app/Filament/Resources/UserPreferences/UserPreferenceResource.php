<?php

namespace App\Filament\Resources\UserPreferences;

use App\Filament\Resources\UserPreferences\Pages\CreateUserPreference;
use App\Filament\Resources\UserPreferences\Pages\EditUserPreference;
use App\Filament\Resources\UserPreferences\Pages\ListUserPreferences;
use App\Filament\Resources\UserPreferences\Schemas\UserPreferenceForm;
use App\Filament\Resources\UserPreferences\Tables\UserPreferencesTable;
use App\Models\UserPreference;
use BackedEnum;
use App\Traits\HasAuthorization;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class UserPreferenceResource extends Resource
{
    use HasAuthorization;

    protected static string $permissionPrefix = 'user-preferences';
    protected static ?string $model = UserPreference::class;

    protected static \UnitEnum|string|null $navigationGroup = 'System';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return UserPreferenceForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return UserPreferencesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListUserPreferences::route('/'),
            'create' => CreateUserPreference::route('/create'),
            'edit' => EditUserPreference::route('/{record}/edit'),
        ];
    }
}

