<?php

namespace App\Filament\Resources\Coupons\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CouponForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Coupon Configuration')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('code')
                            ->label('Coupon Code')
                            ->placeholder('e.g. ZAGO500')
                            ->required()
                            ->maxLength(50)
                            ->unique(ignoreRecord: true)
                            ->dehydrateStateUsing(fn (?string $state): string => strtoupper(trim((string) $state))),
                        Select::make('type')
                            ->label('Discount Type')
                            ->options([
                                'fixed' => 'Fixed Amount (Tk)',
                                'percent' => 'Percentage (%)',
                                'free_delivery' => 'Free Delivery',
                            ])
                            ->default('fixed')
                            ->required(),
                        TextInput::make('value')
                            ->label('Discount Value')
                            ->numeric()
                            ->default(0)
                            ->minValue(0)
                            ->required(),
                        TextInput::make('min_order_amount')
                            ->label('Minimum Order Amount (Tk)')
                            ->numeric()
                            ->prefix('৳')
                            ->default(0),
                        TextInput::make('max_discount')
                            ->label('Max Discount Cap (Tk, for %)')
                            ->numeric()
                            ->prefix('৳'),
                        TextInput::make('usage_limit')
                            ->label('Total Usage Limit (empty = unlimited)')
                            ->numeric()
                            ->minValue(1),
                        DateTimePicker::make('starts_at')->label('Starts At'),
                        DateTimePicker::make('expires_at')->label('Expires At'),
                        Toggle::make('is_active')
                            ->label('Active')
                            ->default(true),
                    ]),
            ]);
    }
}
