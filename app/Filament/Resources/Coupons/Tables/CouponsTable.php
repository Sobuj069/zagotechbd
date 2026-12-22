<?php

namespace App\Filament\Resources\Coupons\Tables;

use App\Models\Coupon;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CouponsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->striped()
            ->columns([
                TextColumn::make('code')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->copyable(),
                TextColumn::make('type')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'percent' => 'Percentage',
                        'free_delivery' => 'Free Delivery',
                        default => 'Fixed',
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'percent' => 'info',
                        'free_delivery' => 'success',
                        default => 'warning',
                    }),
                TextColumn::make('value')
                    ->label('Discount')
                    ->formatStateUsing(fn ($state, Coupon $record): string => $record->formattedValue())
                    ->weight('bold'),
                TextColumn::make('min_order_amount')
                    ->label('Min Order')
                    ->formatStateUsing(fn ($state): string => '৳'.number_format((float) $state, 0)),
                TextColumn::make('used_count')
                    ->label('Used')
                    ->formatStateUsing(fn (int $state, Coupon $record): string => $record->usage_limit ? "{$state} / {$record->usage_limit}" : (string) $state),
                TextColumn::make('expires_at')
                    ->label('Expires')
                    ->dateTime('d M Y')
                    ->placeholder('No expiry'),
                IconColumn::make('is_active')
                    ->label('Active')
                    ->boolean(),
            ])
            ->defaultSort('created_at', 'desc')
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
