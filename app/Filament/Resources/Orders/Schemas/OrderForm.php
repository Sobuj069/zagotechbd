<?php

namespace App\Filament\Resources\Orders\Schemas;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class OrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Order Status')
                    ->columns(4)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('order_number')
                            ->disabled()
                            ->dehydrated(false)
                            ->placeholder('Auto-generated'),
                        Select::make('status')
                            ->options(OrderStatus::class)
                            ->default(OrderStatus::Pending)
                            ->required(),
                        Select::make('payment_method')
                            ->options(PaymentMethod::class)
                            ->default(PaymentMethod::Cod)
                            ->required(),
                        Select::make('payment_status')
                            ->options(PaymentStatus::class)
                            ->default(PaymentStatus::Unpaid)
                            ->required(),
                    ]),
                Section::make('Courier & Live Tracking')
                    ->columns(4)
                    ->columnSpanFull()
                    ->schema([
                        Select::make('courier_provider')
                            ->label('Courier')
                            ->options([
                                'steadfast' => 'Steadfast',
                                'pathao' => 'Pathao',
                            ])
                            ->placeholder('Not Assigned'),
                        TextInput::make('courier_consignment_id')
                            ->label('Consignment ID'),
                        TextInput::make('courier_tracking_code')
                            ->label('Tracking Code'),
                        TextInput::make('courier_status')
                            ->label('Courier Status'),
                    ]),
                Section::make('Customer & Shipping')
                    ->columns(2)
                    ->schema([
                        TextInput::make('customer_name')
                            ->required(),
                        TextInput::make('customer_email')
                            ->label('Customer Email (Optional)')
                            ->email(),
                        TextInput::make('customer_phone')
                            ->tel()
                            ->required(),
                        TextInput::make('city')
                            ->required(),
                        Textarea::make('shipping_address')
                            ->required()
                            ->rows(2)
                            ->columnSpanFull(),
                        TextInput::make('postal_code'),
                        Textarea::make('notes')
                            ->rows(2),
                    ]),
                Section::make('Order Items')
                    ->schema([
                        Repeater::make('items')
                            ->relationship()
                            ->columns(4)
                            ->schema([
                                TextInput::make('product_name')
                                    ->required(),
                                TextInput::make('product_sku')
                                    ->label('SKU')
                                    ->required(),
                                TextInput::make('quantity')
                                    ->numeric()
                                    ->required()
                                    ->minValue(1),
                                TextInput::make('unit_price')
                                    ->numeric()
                                    ->prefix('৳')
                                    ->required(),
                                TextInput::make('line_total')
                                    ->numeric()
                                    ->prefix('৳')
                                    ->required(),
                            ])
                            ->columnSpanFull(),
                    ]),
                Section::make('Totals')
                    ->columns(4)
                    ->schema([
                        TextInput::make('subtotal')
                            ->numeric()
                            ->prefix('৳')
                            ->required(),
                        TextInput::make('shipping_cost')
                            ->numeric()
                            ->prefix('৳')
                            ->default(0)
                            ->required(),
                        TextInput::make('discount')
                            ->numeric()
                            ->prefix('৳')
                            ->default(0)
                            ->required(),
                        TextInput::make('total')
                            ->numeric()
                            ->prefix('৳')
                            ->required(),
                    ]),
            ]);
    }
}
