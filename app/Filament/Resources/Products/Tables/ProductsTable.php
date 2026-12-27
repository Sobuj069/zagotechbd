<?php

namespace App\Filament\Resources\Products\Tables;

use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Collection;

class ProductsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->striped()
            ->columns([
                ImageColumn::make('thumbnail')
                    ->label('Image')
                    ->getStateUsing(fn ($record) => $record->thumbnailUrl())
                    ->square(),
                TextColumn::make('gallery_count')
                    ->label('Photos')
                    ->getStateUsing(fn ($record): int => count($record->galleryUrls()))
                    ->badge()
                    ->color('info'),
                TextColumn::make('name')
                    ->searchable()
                    ->sortable()
                    ->weight('semibold')
                    ->wrap(),
                TextColumn::make('sku')
                    ->label('SKU')
                    ->searchable()
                    ->color('gray'),
                TextColumn::make('barcode')
                    ->label('Barcode')
                    ->getStateUsing(fn ($record): string => $record->barcodeValue())
                    ->searchable()
                    ->copyable()
                    ->toggleable(),
                TextColumn::make('category.name')
                    ->badge()
                    ->sortable(),
                TextColumn::make('brand.name')
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('price')
                    ->formatStateUsing(fn ($state) => '৳'.number_format((float) $state, 0))
                    ->sortable(),
                TextColumn::make('stock')
                    ->numeric()
                    ->sortable()
                    ->badge()
                    ->color(fn (int $state): string => match (true) {
                        $state === 0 => 'danger',
                        $state <= 5 => 'warning',
                        default => 'success',
                    }),
                IconColumn::make('is_featured')
                    ->label('Featured')
                    ->boolean(),
                IconColumn::make('is_active')
                    ->label('Active')
                    ->boolean(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('category')
                    ->relationship('category', 'name'),
                SelectFilter::make('brand')
                    ->relationship('brand', 'name'),
                TernaryFilter::make('is_featured')
                    ->label('Featured'),
                TernaryFilter::make('is_active')
                    ->label('Active'),
            ])
            ->recordActionsColumnLabel('Actions')
            ->recordActions([
                ActionGroup::make([
                    Action::make('view_storefront')
                        ->label('View on Site')
                        ->icon('heroicon-o-arrow-top-right-on-square')
                        ->color('gray')
                        ->url(fn ($record): string => route('product.show', $record))
                        ->openUrlInNewTab(),
                    Action::make('print_barcode')
                        ->label('Print Barcode')
                        ->icon('heroicon-o-qr-code')
                        ->color('info')
                        ->url(fn ($record): string => route('admin.products.barcodes', ['ids' => $record->id, 'copies' => 1]))
                        ->openUrlInNewTab(),
                    EditAction::make(),
                    DeleteAction::make(),
                ])
                    ->label('Actions')
                    ->icon('heroicon-m-ellipsis-vertical')
                    ->color('primary')
                    ->button(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('bulk_print_barcodes')
                        ->label('Print Barcodes')
                        ->icon('heroicon-o-qr-code')
                        ->color('info')
                        ->modalHeading('Print Product Barcodes')
                        ->schema([
                            TextInput::make('copies')
                                ->label('Copies per Product')
                                ->numeric()
                                ->default(1)
                                ->minValue(1)
                                ->maxValue(100)
                                ->required(),
                        ])
                        ->action(function (Collection $records, array $data, $livewire): void {
                            $ids = $records->pluck('id')->implode(',');
                            $copies = max(1, min(100, (int) ($data['copies'] ?? 1)));
                            $url = route('admin.products.barcodes', ['ids' => $ids, 'copies' => $copies]);
                            $safeUrl = json_encode($url);
                            $livewire->js("window.open({$safeUrl}, '_blank');");

                            Notification::make()
                                ->title("Ready to print barcodes ({$records->count()} product(s) × {$copies})")
                                ->body('Uses your custom Barcode Designer layout.')
                                ->success()
                                ->actions([
                                    Action::make('open_barcodes')
                                        ->label('Open Barcodes')
                                        ->url($url)
                                        ->openUrlInNewTab(),
                                ])
                                ->send();
                        }),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
