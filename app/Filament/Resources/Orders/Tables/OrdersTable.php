<?php

namespace App\Filament\Resources\Orders\Tables;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Services\BlocklistService;
use App\Services\CourierManager;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Collection;

class OrdersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->striped()
            ->columns([
                TextColumn::make('order_number')
                    ->searchable()
                    ->sortable()
                    ->weight('semibold')
                    ->copyable(),
                TextColumn::make('customer_name')
                    ->searchable()
                    ->description(fn ($record) => $record->customer_phone),
                TextColumn::make('city')
                    ->searchable(),
                TextColumn::make('payment_method')
                    ->badge(),
                TextColumn::make('payment_status')
                    ->badge(),
                TextColumn::make('status')
                    ->badge(),
                TextColumn::make('courier_provider')
                    ->label('Courier')
                    ->badge()
                    ->formatStateUsing(fn ($state): string => $state ? ucfirst((string) $state) : '—')
                    ->color(fn ($state): string => match ($state) {
                        'steadfast' => 'success',
                        'pathao' => 'danger',
                        default => 'gray',
                    })
                    ->description(fn ($record): ?string => $record->courier_consignment_id
                        ? trim($record->courier_consignment_id.($record->courier_status ? ' · '.$record->courier_status : ''))
                        : null),
                TextColumn::make('total')
                    ->formatStateUsing(fn ($state) => '৳'.number_format((float) $state, 0))
                    ->sortable()
                    ->weight('semibold'),
                TextColumn::make('created_at')
                    ->label('Ordered At')
                    ->dateTime('d M Y, h:i A')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('status')
                    ->options(OrderStatus::class),
                SelectFilter::make('payment_status')
                    ->options(PaymentStatus::class),
                SelectFilter::make('payment_method')
                    ->options(PaymentMethod::class),
                SelectFilter::make('courier_provider')
                    ->label('Courier')
                    ->options([
                        'steadfast' => 'Steadfast',
                        'pathao' => 'Pathao',
                    ]),
            ])
            ->recordActionsColumnLabel('Actions')
            ->recordActions([
                ActionGroup::make([
                    Action::make('send_steadfast')
                        ->label('Send to Steadfast')
                        ->icon('heroicon-o-truck')
                        ->color('success')
                        ->visible(fn ($record): bool => empty($record->courier_consignment_id)
                            && app(CourierManager::class)->steadfast->isEnabled())
                        ->action(function ($record): void {
                            $result = app(CourierManager::class)->send($record, 'steadfast');
                            Notification::make()
                                ->title($result['success'] ? "Sent {$record->order_number} to Steadfast" : 'Steadfast Dispatch Failed')
                                ->body($result['success'] ? 'Consignment: '.($result['consignment_id'] ?? '') : $result['message'])
                                ->{$result['success'] ? 'success' : 'danger'}()
                                ->send();
                        }),
                    Action::make('send_pathao')
                        ->label('Send to Pathao')
                        ->icon('heroicon-o-paper-airplane')
                        ->color('info')
                        ->visible(fn ($record): bool => empty($record->courier_consignment_id)
                            && app(CourierManager::class)->pathao->isEnabled())
                        ->action(function ($record): void {
                            $result = app(CourierManager::class)->send($record, 'pathao');
                            Notification::make()
                                ->title($result['success'] ? "Sent {$record->order_number} to Pathao" : 'Pathao Dispatch Failed')
                                ->body($result['success'] ? 'Consignment: '.($result['consignment_id'] ?? '') : $result['message'])
                                ->{$result['success'] ? 'success' : 'danger'}()
                                ->send();
                        }),
                    Action::make('sync_courier')
                        ->label('Sync Courier Status')
                        ->icon('heroicon-o-arrow-path')
                        ->color('warning')
                        ->visible(fn ($record): bool => ! empty($record->courier_consignment_id))
                        ->action(function ($record): void {
                            $result = app(CourierManager::class)->syncStatus($record);
                            Notification::make()
                                ->title($result['success'] ? 'Courier Status Synced' : 'Sync Failed')
                                ->body($result['message'] ?? '')
                                ->{$result['success'] ? 'success' : 'danger'}()
                                ->send();
                        }),
                    Action::make('print_label')
                        ->label('Print Label')
                        ->icon('heroicon-o-printer')
                        ->color('gray')
                        ->url(fn ($record): string => route('admin.orders.labels', ['ids' => $record->id]))
                        ->openUrlInNewTab(),
                    Action::make('print_invoice')
                        ->label('Print Invoice (A4/A5)')
                        ->icon('heroicon-o-document-text')
                        ->color('info')
                        ->url(fn ($record): string => route('admin.orders.invoices', ['ids' => $record->id, 'paper' => 'a4']))
                        ->openUrlInNewTab(),
                    EditAction::make(),
                    Action::make('block_phone')
                        ->label('Block Phone')
                        ->icon('heroicon-o-no-symbol')
                        ->color('warning')
                        ->requiresConfirmation()
                        ->action(function ($record): void {
                            app(BlocklistService::class)->block('phone', (string) $record->customer_phone, "Blocked from order {$record->order_number}");
                            Notification::make()->title("Blocked {$record->customer_phone}")->danger()->send();
                        }),
                    DeleteAction::make(),
                ])
                    ->label('Actions')
                    ->icon('heroicon-m-ellipsis-vertical')
                    ->color('primary')
                    ->button(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('bulk_send_courier')
                        ->label('Send to Courier')
                        ->icon('heroicon-o-truck')
                        ->color('success')
                        ->modalHeading('Send Selected Orders to Courier')
                        ->modalDescription('Choose Steadfast or Pathao. Orders already assigned a consignment ID will be skipped automatically.')
                        ->schema([
                            Select::make('provider')
                                ->label('Select Courier')
                                ->options(function (): array {
                                    $manager = app(CourierManager::class);

                                    return [
                                        'steadfast' => 'Steadfast Courier'.($manager->steadfast->isEnabled() ? ' (Active)' : ' (Not Configured)'),
                                        'pathao' => 'Pathao Courier'.($manager->pathao->isEnabled() ? ' (Active)' : ' (Not Configured)'),
                                    ];
                                })
                                ->default(fn (): string => app(CourierManager::class)->defaultProvider() ?: 'steadfast')
                                ->required(),
                        ])
                        ->deselectRecordsAfterCompletion()
                        ->action(function (Collection $records, array $data): void {
                            $manager = app(CourierManager::class);
                            $provider = (string) ($data['provider'] ?? '');
                            $isEnabled = match ($provider) {
                                'steadfast' => $manager->steadfast->isEnabled(),
                                'pathao' => $manager->pathao->isEnabled(),
                                default => false,
                            };

                            if (! $isEnabled) {
                                Notification::make()
                                    ->title(ucfirst($provider).' is not configured yet')
                                    ->body('Please save your API credentials in Sales → Courier Settings first.')
                                    ->warning()
                                    ->actions([
                                        Action::make('open_courier_settings')
                                            ->label('Open Courier Settings')
                                            ->url(url('/admin/courier-settings')),
                                    ])
                                    ->send();

                                return;
                            }

                            $ok = 0;
                            $skipped = 0;
                            $fail = 0;
                            $lastError = '';

                            foreach ($records as $record) {
                                if ($record->courier_consignment_id) {
                                    $skipped++;

                                    continue;
                                }
                                $res = $manager->send($record, $provider);
                                if ($res['success']) {
                                    $ok++;
                                } else {
                                    $fail++;
                                    $lastError = (string) ($res['message'] ?? 'Unknown error');
                                }
                            }

                            $summary = "Sent: {$ok} · Skipped: {$skipped} · Failed: {$fail}";
                            if ($fail > 0 && $lastError !== '') {
                                $summary .= " — {$lastError}";
                            }

                            Notification::make()
                                ->title(ucfirst($provider).' Bulk Dispatch Complete')
                                ->body($summary)
                                ->{$fail > 0 ? 'warning' : 'success'}()
                                ->send();
                        }),
                    BulkAction::make('bulk_print_labels')
                        ->label('Print Labels')
                        ->icon('heroicon-o-printer')
                        ->color('info')
                        ->action(function (Collection $records, $livewire): void {
                            $ids = $records->pluck('id')->implode(',');
                            if ($ids === '') {
                                return;
                            }

                            $url = route('admin.orders.labels', ['ids' => $ids]);
                            $safeUrl = json_encode($url);
                            $livewire->js("window.open({$safeUrl}, '_blank');");

                            Notification::make()
                                ->title("Ready to print {$records->count()} label(s)")
                                ->body('If a new tab did not open automatically, click the button below.')
                                ->success()
                                ->actions([
                                    Action::make('open_labels')
                                        ->label('Open Print Preview')
                                        ->url($url)
                                        ->openUrlInNewTab(),
                                ])
                                ->send();
                        }),
                    BulkAction::make('bulk_print_invoices')
                        ->label('Print Invoices (A4/A5)')
                        ->icon('heroicon-o-document-text')
                        ->color('primary')
                        ->modalHeading('Print Order Invoices')
                        ->schema([
                            Select::make('paper')
                                ->label('Paper Size')
                                ->options([
                                    'a4' => 'A4 (Full Page — 210×297 mm)',
                                    'a5' => 'A5 (Compact — 148×210 mm)',
                                ])
                                ->default('a4')
                                ->required(),
                        ])
                        ->action(function (Collection $records, array $data, $livewire): void {
                            $ids = $records->pluck('id')->implode(',');
                            if ($ids === '') {
                                return;
                            }

                            $paper = ($data['paper'] ?? 'a4') === 'a5' ? 'a5' : 'a4';
                            $url = route('admin.orders.invoices', ['ids' => $ids, 'paper' => $paper]);
                            $safeUrl = json_encode($url);
                            $livewire->js("window.open({$safeUrl}, '_blank');");

                            Notification::make()
                                ->title("Ready to print {$records->count()} ".strtoupper($paper).' invoice(s)')
                                ->body('Click below if a new tab did not open automatically.')
                                ->success()
                                ->actions([
                                    Action::make('open_invoices')
                                        ->label('Open Invoices')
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
