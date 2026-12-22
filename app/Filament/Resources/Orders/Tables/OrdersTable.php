<?php

namespace App\Filament\Resources\Orders\Tables;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Services\BlocklistService;
use App\Services\CourierManager;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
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
            ->recordActions([
                Action::make('send_steadfast')
                    ->label('Steadfast')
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
                    ->label('Pathao')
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
                    ->label('Sync')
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
                EditAction::make(),
                Action::make('block_phone')
                    ->label('Block')
                    ->icon('heroicon-o-no-symbol')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->action(function ($record): void {
                        app(BlocklistService::class)->block('phone', (string) $record->customer_phone, "Blocked from order {$record->order_number}");
                        Notification::make()->title("Blocked {$record->customer_phone}")->danger()->send();
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('bulk_send_courier')
                        ->label('Send Selected to Courier')
                        ->icon('heroicon-o-truck')
                        ->color('success')
                        ->visible(fn (): bool => app(CourierManager::class)->defaultProvider() !== null)
                        ->requiresConfirmation()
                        ->action(function (Collection $records): void {
                            $manager = app(CourierManager::class);
                            $provider = $manager->defaultProvider();
                            if (! $provider) {
                                Notification::make()->title('No courier configured')->danger()->send();

                                return;
                            }

                            $ok = 0;
                            $fail = 0;
                            foreach ($records as $record) {
                                if ($record->courier_consignment_id) {
                                    continue;
                                }
                                $res = $manager->send($record, $provider);
                                $res['success'] ? $ok++ : $fail++;
                            }

                            Notification::make()
                                ->title("Bulk {$provider} dispatch finished")
                                ->body("Sent: {$ok}, Failed: {$fail}")
                                ->{$fail > 0 ? 'warning' : 'success'}()
                                ->send();
                        }),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
