<?php

namespace App\Filament\Resources\ProductReviews\Tables;

use App\Models\ProductReview;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class ProductReviewsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->striped()
            ->columns([
                TextColumn::make('product.name')
                    ->label('Product')
                    ->searchable()
                    ->limit(32)
                    ->weight('semibold'),
                TextColumn::make('reviewer_name')
                    ->label('Customer')
                    ->searchable()
                    ->description(fn (ProductReview $record): string => $record->reviewer_email),
                TextColumn::make('rating')
                    ->badge()
                    ->formatStateUsing(fn (int $state): string => str_repeat('★', $state).' ('.$state.')')
                    ->color(fn (int $state): string => $state >= 4 ? 'success' : ($state === 3 ? 'warning' : 'danger'))
                    ->sortable(),
                TextColumn::make('comment')
                    ->limit(45)
                    ->wrap(),
                IconColumn::make('is_approved')
                    ->label('Approved')
                    ->boolean(),
                TextColumn::make('created_at')
                    ->label('Submitted')
                    ->since()
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                TernaryFilter::make('is_approved')->label('Approved'),
            ])
            ->recordActions([
                Action::make('approve')
                    ->label('Approve')
                    ->color('success')
                    ->icon('heroicon-o-check-circle')
                    ->visible(fn (ProductReview $record): bool => ! $record->is_approved)
                    ->action(fn (ProductReview $record) => $record->update([
                        'is_approved' => true,
                        'approved_at' => now(),
                        'approved_by' => Auth::id(),
                    ])),
                Action::make('unapprove')
                    ->label('Hide')
                    ->color('warning')
                    ->icon('heroicon-o-eye-slash')
                    ->visible(fn (ProductReview $record): bool => $record->is_approved)
                    ->action(fn (ProductReview $record) => $record->update(['is_approved' => false])),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
