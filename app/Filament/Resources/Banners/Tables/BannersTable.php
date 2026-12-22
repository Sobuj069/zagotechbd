<?php

namespace App\Filament\Resources\Banners\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class BannersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->striped()
            ->columns([
                ImageColumn::make('image')
                    ->label('Preview')
                    ->getStateUsing(fn ($record) => $record->imageUrl())
                    ->width(110)
                    ->height(56),
                TextColumn::make('title')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),
                TextColumn::make('placement')
                    ->label('Placement')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => $state === 'hero_slider' ? 'Hero Slider' : 'Promo Right')
                    ->color(fn (string $state): string => $state === 'hero_slider' ? 'success' : 'warning'),
                TextColumn::make('badge')
                    ->searchable(),
                TextColumn::make('cta_label')
                    ->label('Button')
                    ->toggleable(),
                TextColumn::make('cta_url')
                    ->label('Link')
                    ->color('gray')
                    ->limit(30),
                TextColumn::make('sort_order')
                    ->label('Order')
                    ->numeric()
                    ->sortable(),
                IconColumn::make('is_active')
                    ->label('Active')
                    ->boolean(),
            ])
            ->defaultSort('sort_order')
            ->filters([
                SelectFilter::make('placement')
                    ->options([
                        'hero_slider' => 'Hero Slider',
                        'promo_right' => 'Promo Right',
                    ]),
                TernaryFilter::make('is_active')
                    ->label('Active'),
            ])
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
