<?php

namespace App\Filament\Resources\BlockedCustomers\Schemas;

use App\Services\BlocklistService;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class BlockedCustomerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Block Phone Number or IP Address')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        Select::make('type')
                            ->options([
                                'phone' => 'Phone Number (Bangladesh)',
                                'ip' => 'IP Address',
                            ])
                            ->default('phone')
                            ->live()
                            ->required(),
                        TextInput::make('value')
                            ->label('Phone / IP Value')
                            ->placeholder('e.g. 01711223344 or 103.145.x.x')
                            ->required()
                            ->dehydrateStateUsing(fn (?string $state, Get $get): string => app(BlocklistService::class)->normalizeValue((string) $get('type'), (string) $state)),
                        TextInput::make('reason')
                            ->label('Reason')
                            ->placeholder('e.g. Fake COD order / Repeated prank returns')
                            ->maxLength(255)
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
