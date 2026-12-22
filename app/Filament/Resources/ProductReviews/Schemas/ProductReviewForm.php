<?php

namespace App\Filament\Resources\ProductReviews\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ProductReviewForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Review Details')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        Select::make('product_id')
                            ->relationship('product', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),
                        Select::make('rating')
                            ->options([
                                5 => '5 Stars — Excellent',
                                4 => '4 Stars — Good',
                                3 => '3 Stars — Average',
                                2 => '2 Stars — Fair',
                                1 => '1 Star — Poor',
                            ])
                            ->default(5)
                            ->required(),
                        TextInput::make('reviewer_name')->required()->maxLength(120),
                        TextInput::make('reviewer_email')->email()->required()->maxLength(150),
                        TextInput::make('title')->maxLength(160)->columnSpanFull(),
                        Textarea::make('comment')->required()->rows(4)->columnSpanFull(),
                        Toggle::make('is_approved')
                            ->label('Approved & Visible on Storefront')
                            ->default(true),
                    ]),
            ]);
    }
}
