<?php

namespace App\Filament\Widgets;

use App\Models\AuditLog;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

class RecentActivityTable extends TableWidget
{
    protected static ?string $heading = 'Recent Activity';
    protected int|string|array $columnSpan = 'full';

protected static ?int $sort = 2;
  

    public function table(Table $table): Table
    {
        return $table
            ->query(fn(): Builder => AuditLog::query()->latest())
            ->columns([
                TextColumn::make('created_at')
                    ->label('Time')
                    ->dateTime('M d, Y h:i A'),

                TextColumn::make('user.name')
                    ->label('User')
                    ->default('System'),

                TextColumn::make('module')
                    ->badge(),

                TextColumn::make('action')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'created' => 'success',
                        'updated' => 'warning',
                        'deleted' => 'danger',
                        default => 'gray',
                    }),

                TextColumn::make('record_type')
                    ->label('Record')
                    ->formatStateUsing(fn($state) => class_basename($state)),
            ]);
    }
}
