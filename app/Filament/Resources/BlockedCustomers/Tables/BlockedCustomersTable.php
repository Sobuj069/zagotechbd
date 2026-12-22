<?php

namespace App\Filament\Resources\BlockedCustomers\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class BlockedCustomersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->striped()
            ->columns([
                TextColumn::make('type')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => strtoupper($state))
                    ->color(fn (string $state): string => $state === 'phone' ? 'danger' : 'warning'),
                TextColumn::make('value')
                    ->searchable()
                    ->weight('bold')
                    ->copyable(),
                TextColumn::make('reason')
                    ->searchable()
                    ->placeholder('—')
                    ->wrap(),
                TextColumn::make('hits_count')
                    ->label('Blocked Hits')
                    ->badge()
                    ->color('danger')
                    ->sortable(),
                TextColumn::make('last_blocked_at')
                    ->label('Last Attempt')
                    ->since()
                    ->placeholder('Never'),
                TextColumn::make('created_at')
                    ->label('Added')
                    ->dateTime('d M Y')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()->label('Unblock'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()->label('Unblock Selected'),
                ]),
            ]);
    }
}
