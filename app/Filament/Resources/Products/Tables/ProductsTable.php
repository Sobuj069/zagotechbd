<?php

namespace App\Filament\Resources\Products\Tables;

use App\Filament\Resources\Products\ProductResource;
use App\Models\Category;
use App\Models\HomeSection;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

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
                TextColumn::make('homeSections.title')
                    ->label('Sections')
                    ->badge()
                    ->color('primary')
                    ->placeholder('—')
                    ->wrap()
                    ->toggleable(),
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
                    Action::make('assign_sections')
                        ->label('Set Page Sections')
                        ->icon('heroicon-o-squares-2x2')
                        ->color('primary')
                        ->visible(fn (): bool => Schema::hasTable('home_sections'))
                        ->fillForm(fn ($record): array => [
                            'section_ids' => $record->homeSections()->pluck('home_sections.id')->all(),
                        ])
                        ->schema([
                            Select::make('section_ids')
                                ->label('Show this product in sections')
                                ->multiple()
                                ->preload()
                                ->searchable()
                                ->options(fn (): array => HomeSection::query()->ordered()->pluck('title', 'id')->all())
                                ->helperText('Selected sections show this product pinned at the front.'),
                        ])
                        ->action(function ($record, array $data): void {
                            $ids = array_values(array_map('intval', $data['section_ids'] ?? []));
                            $sync = [];
                            foreach ($ids as $idx => $id) {
                                $sync[$id] = ['sort_order' => $idx];
                            }
                            $record->homeSections()->sync($sync);

                            Notification::make()
                                ->title('Sections updated for '.$record->name)
                                ->success()
                                ->send();
                        }),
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
                Action::make('manage_sections')
                    ->label('Page Sections (Add / Reorder)')
                    ->icon('heroicon-o-squares-2x2')
                    ->color('primary')
                    ->slideOver()
                    ->modalWidth('4xl')
                    ->modalHeading('Manage & Reorder Homepage Sections')
                    ->modalDescription('Drag and drop rows to choose which section appears first and which comes after on the homepage. Existing product assignments stay intact when reordering or renaming.')
                    ->visible(fn (): bool => Schema::hasTable('home_sections'))
                    ->fillForm(fn (): array => [
                        'sections' => HomeSection::query()
                            ->ordered()
                            ->get()
                            ->map(fn (HomeSection $section): array => [
                                'id' => $section->id,
                                'title' => $section->title,
                                'type' => $section->type,
                                'category_slug' => $section->category_slug,
                                'limit' => $section->limit,
                                'is_active' => $section->is_active,
                            ])
                            ->all(),
                    ])
                    ->schema([
                        Repeater::make('sections')
                            ->label('')
                            ->reorderable()
                            ->addActionLabel('+ Add New Section')
                            ->itemLabel(fn (array $state): ?string => filled($state['title'] ?? null)
                                ? $state['title'].(($state['is_active'] ?? true) ? '' : ' (Hidden)')
                                : 'New Section')
                            ->columns(4)
                            ->schema([
                                Hidden::make('id'),
                                TextInput::make('title')
                                    ->label('Section Title')
                                    ->required()
                                    ->maxLength(120)
                                    ->placeholder('e.g. Best Selling, Eid Special'),
                                Select::make('type')
                                    ->label('Product Source')
                                    ->options(HomeSection::typeOptions())
                                    ->default('manual')
                                    ->required(),
                                Select::make('category_slug')
                                    ->label('Category (optional)')
                                    ->options(fn (): array => Category::query()->orderBy('name')->pluck('name', 'slug')->all())
                                    ->searchable()
                                    ->placeholder('All categories'),
                                TextInput::make('limit')
                                    ->label('Max Products')
                                    ->numeric()
                                    ->default(6)
                                    ->minValue(1)
                                    ->maxValue(24)
                                    ->required(),
                                Toggle::make('is_active')
                                    ->label('Visible on Homepage')
                                    ->default(true)
                                    ->columnSpanFull(),
                            ]),
                    ])
                    ->action(function (array $data, $livewire): void {
                        $rows = array_values($data['sections'] ?? []);
                        $keptIds = [];

                        DB::transaction(function () use ($rows, &$keptIds): void {
                            foreach ($rows as $index => $row) {
                                $title = trim((string) ($row['title'] ?? ''));
                                if ($title === '') {
                                    continue;
                                }

                                $sectionId = isset($row['id']) && is_numeric($row['id']) ? (int) $row['id'] : null;
                                $existing = $sectionId ? HomeSection::query()->find($sectionId) : null;
                                $payload = [
                                    'title' => $title,
                                    'type' => array_key_exists((string) ($row['type'] ?? ''), HomeSection::typeOptions())
                                        ? (string) $row['type']
                                        : 'manual',
                                    'category_slug' => ($row['category_slug'] ?? '') !== '' ? (string) $row['category_slug'] : null,
                                    'limit' => max(1, min(24, (int) ($row['limit'] ?? 6))),
                                    'sort_order' => $index,
                                    'is_active' => (bool) ($row['is_active'] ?? true),
                                ];

                                if ($existing) {
                                    if ($existing->title !== $title) {
                                        $payload['slug'] = HomeSection::makeUniqueSlug($title, $existing->id);
                                    }
                                    $existing->update($payload);
                                    $keptIds[] = $existing->id;
                                } else {
                                    $payload['slug'] = HomeSection::makeUniqueSlug($title);
                                    $created = HomeSection::query()->create($payload);
                                    $keptIds[] = $created->id;
                                }
                            }

                            if ($keptIds !== []) {
                                HomeSection::query()->whereNotIn('id', $keptIds)->delete();
                            } else {
                                HomeSection::query()->delete();
                            }
                        });

                        Notification::make()
                            ->title('Homepage sections saved & reordered')
                            ->body(count($keptIds).' section(s) synced with the live storefront.')
                            ->success()
                            ->send();

                        if (method_exists($livewire, 'redirect')) {
                            $referer = request()->header('Referer');
                            $target = ($referer && ! str_contains($referer, 'livewire'))
                                ? $referer
                                : ProductResource::getUrl('index');
                            $livewire->redirect($target);
                        }
                    }),
                BulkAction::make('bulk_assign_sections')
                    ->label('Add to Section')
                    ->icon('heroicon-o-squares-plus')
                    ->color('success')
                    ->visible(fn (): bool => Schema::hasTable('home_sections'))
                    ->modalHeading('Assign Selected Products to Homepage Section(s)')
                    ->modalDescription('Check the sections where you want these selected products to appear.')
                    ->schema([
                        CheckboxList::make('section_ids')
                            ->label('Choose Page Section(s)')
                            ->required()
                            ->columns(2)
                            ->options(fn (): array => HomeSection::query()->ordered()->pluck('title', 'id')->all()),
                        Radio::make('mode')
                            ->label('Action')
                            ->options([
                                'attach' => 'Add to checked sections (keep existing sections)',
                                'replace' => 'Replace (put ONLY in checked sections)',
                                'detach' => 'Remove from checked sections',
                            ])
                            ->default('attach')
                            ->required(),
                    ])
                    ->action(function (Collection $records, array $data, $livewire): void {
                        $sectionIds = array_values(array_map('intval', $data['section_ids'] ?? []));
                        $mode = (string) ($data['mode'] ?? 'attach');
                        $productIds = $records->pluck('id')->all();

                        if ($mode === 'replace') {
                            foreach ($records as $record) {
                                $record->homeSections()->sync($sectionIds);
                            }
                            $message = $records->count().' product(s) moved to '.count($sectionIds).' section(s)';
                        } elseif ($mode === 'detach') {
                            foreach ($sectionIds as $sectionId) {
                                $section = HomeSection::query()->find($sectionId);
                                $section?->products()->detach($productIds);
                            }
                            $message = $records->count().' product(s) removed from '.count($sectionIds).' section(s)';
                        } else {
                            foreach ($sectionIds as $sectionId) {
                                $section = HomeSection::query()->find($sectionId);
                                $section?->products()->syncWithoutDetaching($productIds);
                            }
                            $message = $records->count().' product(s) added to '.count($sectionIds).' section(s)';
                        }

                        Notification::make()
                            ->title($message)
                            ->success()
                            ->send();

                        if (method_exists($livewire, 'redirect')) {
                            $referer = request()->header('Referer');
                            $target = ($referer && ! str_contains($referer, 'livewire'))
                                ? $referer
                                : ProductResource::getUrl('index');
                            $livewire->redirect($target);
                        }
                    }),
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
