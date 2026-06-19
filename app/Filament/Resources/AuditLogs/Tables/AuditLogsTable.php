<?php

namespace App\Filament\Resources\AuditLogs\Tables;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class AuditLogsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('created_at')
                    ->label('Date & Time')
                    ->dateTime('M d, Y h:i A')
                    ->sortable(),

                TextColumn::make('user.name')
                    ->label('User')
                    ->default('System')
                    ->searchable(),

                TextColumn::make('module')
                    ->badge()
                    ->searchable(),

                TextColumn::make('action')
                    ->badge()
                    ->searchable(),

                TextColumn::make('record_type')
                    ->label('Record')
                    ->formatStateUsing(fn ($state) => class_basename($state))
                    ->searchable(),

                TextColumn::make('record_id')
                    ->label('Record ID')
                    ->sortable(),

                TextColumn::make('ip_address')
                    ->label('IP')
                    ->searchable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([])
            ->recordActions([])
            ->toolbarActions([]);
    }
}