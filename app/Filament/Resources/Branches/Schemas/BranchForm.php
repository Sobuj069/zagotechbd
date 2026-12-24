<?php

namespace App\Filament\Resources\Branches\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class BranchForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Showroom / Branch Details')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('name')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('e.g. Multiplan Center, Dhaka'),
                        TextInput::make('phone')
                            ->tel()
                            ->required()
                            ->maxLength(50)
                            ->placeholder('e.g. 09612-000811'),
                        Textarea::make('address')
                            ->required()
                            ->rows(2)
                            ->columnSpanFull(),
                        TextInput::make('map_url')
                            ->label('Google Maps URL (Optional)')
                            ->maxLength(1000)
                            ->placeholder('https://maps.google.com/...')
                            ->helperText('Paste any Google Maps share link (or leave blank).'),
                        TextInput::make('sort_order')
                            ->numeric()
                            ->default(1)
                            ->required(),
                        Toggle::make('is_active')
                            ->label('Active / Visible')
                            ->default(true),
                    ]),
            ]);
    }
}
