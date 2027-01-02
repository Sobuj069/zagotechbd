<?php

namespace App\Filament\Resources\Banners\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class BannerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Banner Content')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        Select::make('placement')
                            ->label('Section Placement')
                            ->options([
                                'hero_slider' => 'Hero Slider (Main Left Carousel)',
                                'promo_right' => 'Right Promo Card (Desktop Stacked)',
                            ])
                            ->default('hero_slider')
                            ->required(),
                        TextInput::make('sort_order')
                            ->label('Sort Order')
                            ->numeric()
                            ->default(1)
                            ->required(),
                        TextInput::make('title')
                            ->label('Overlay Heading (Optional)')
                            ->maxLength(120)
                            ->placeholder('Leave blank for pure image banner')
                            ->helperText('Leave Title, Badge & Button Text blank if your banner image already has text.')
                            ->dehydrateStateUsing(fn (?string $state): string => trim((string) $state)),
                        TextInput::make('badge')
                            ->label('Badge (Optional)')
                            ->maxLength(50)
                            ->placeholder('e.g. Winter Tech Fest'),
                        Select::make('badge_color')
                            ->label('Badge Color')
                            ->options([
                                'green' => 'Brand Green (#72BF44)',
                                'gold' => 'Promo Gold (#FFD700)',
                                'red' => 'Sale Red (#DC3545)',
                            ])
                            ->default('green')
                            ->required(),
                        Toggle::make('is_active')
                            ->label('Active / Visible')
                            ->default(true),
                        TextInput::make('cta_label')
                            ->label('Button Text')
                            ->placeholder('e.g. Shop Now'),
                        TextInput::make('cta_url')
                            ->label('Link URL')
                            ->placeholder('e.g. /shop or /shop?category=laptops'),
                        FileUpload::make('image')
                            ->label('Banner Image')
                            ->helperText('Recommended size (12:5 ratio): Hero Slider 1680×700px (or 1200×500px) · Right Promo Card 840×350px. Scales edge-to-edge cleanly at any zoom level.')
                            ->image()
                            ->disk('public')
                            ->visibility('public')
                            ->directory('banners')
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp', 'image/gif'])
                            ->maxSize(10240)
                            ->fetchFileInformation(false)
                            ->imagePreviewHeight('180')
                            ->openable()
                            ->downloadable()
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
