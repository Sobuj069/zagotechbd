<?php

namespace App\Filament\Resources\SitePages\Tables;

use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class SitePagesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->striped()
            ->columns([
                TextColumn::make('title')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->description(fn ($record): string => '/page/'.$record->slug),
                TextColumn::make('section')
                    ->label('Footer Column')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'company' => 'Company',
                        'policies' => 'Policies & Help',
                        default => 'Hidden',
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'company' => 'info',
                        'policies' => 'success',
                        default => 'gray',
                    }),
                TextColumn::make('sort_order')
                    ->label('Order')
                    ->numeric()
                    ->sortable(),
                IconColumn::make('show_in_footer')
                    ->label('Footer')
                    ->boolean(),
                IconColumn::make('is_active')
                    ->label('Published')
                    ->boolean(),
            ])
            ->defaultSort('sort_order')
            ->filters([
                SelectFilter::make('section')
                    ->label('Footer Column')
                    ->options([
                        'company' => 'Company',
                        'policies' => 'Policies & Help',
                        'none' => 'Hidden',
                    ]),
            ])
            ->recordActions([
                Action::make('view')
                    ->label('View')
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->color('gray')
                    ->url(fn ($record): string => route('page.show', $record))
                    ->openUrlInNewTab(),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
