<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Product Information')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('name')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (Set $set, ?string $state) => $set('slug', Str::slug((string) $state))),
                        TextInput::make('slug')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),
                        Select::make('category_id')
                            ->relationship('category', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),
                        Select::make('brand_id')
                            ->relationship('brand', 'name')
                            ->searchable()
                            ->preload(),
                        TextInput::make('sku')
                            ->label('SKU')
                            ->required()
                            ->unique(ignoreRecord: true),
                        TextInput::make('barcode')
                            ->label('Barcode (Optional)')
                            ->maxLength(80)
                            ->placeholder('Leave blank to auto-generate')
                            ->helperText('Custom EAN/Code128 barcode. Auto-generated using Barcode Designer prefix if blank.'),
                        TextInput::make('warranty')
                            ->placeholder('e.g. 2 Years Official Warranty'),
                        TextInput::make('short_description')
                            ->maxLength(500)
                            ->columnSpanFull(),
                        Textarea::make('description')
                            ->rows(4)
                            ->columnSpanFull(),
                    ]),
                Section::make('Pricing & Inventory')
                    ->columns(3)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('price')
                            ->required()
                            ->numeric()
                            ->prefix('৳')
                            ->minValue(0),
                        TextInput::make('compare_price')
                            ->label('Regular / Compare Price')
                            ->numeric()
                            ->prefix('৳')
                            ->minValue(0),
                        TextInput::make('stock')
                            ->required()
                            ->numeric()
                            ->default(0)
                            ->minValue(0),
                        Toggle::make('is_featured')
                            ->label('Featured on Home')
                            ->default(false),
                        Toggle::make('is_active')
                            ->label('Published')
                            ->default(true),
                        Select::make('homeSections')
                            ->label('Homepage Sections')
                            ->relationship('homeSections', 'title', fn ($query) => $query->orderBy('sort_order')->orderBy('id'))
                            ->multiple()
                            ->preload()
                            ->searchable()
                            ->helperText('Choose which homepage section rows this product appears in (pinned first).')
                            ->columnSpanFull(),
                    ]),
                Section::make('Product Images (Main + Multiple Gallery)')
                    ->description('Upload one main thumbnail and as many extra gallery photos as needed (drag to reorder, max 10).')
                    ->columns(1)
                    ->columnSpanFull()
                    ->schema([
                        FileUpload::make('thumbnail')
                            ->label('Main Thumbnail Image')
                            ->image()
                            ->disk('public')
                            ->visibility('public')
                            ->directory('products')
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp', 'image/gif'])
                            ->maxSize(10240)
                            ->fetchFileInformation(false)
                            ->imagePreviewHeight('160')
                            ->openable()
                            ->downloadable(),
                        FileUpload::make('gallery')
                            ->label('Gallery Images (Multiple Photos)')
                            ->helperText('Select multiple images together or add more one by one — drag tiles to change order.')
                            ->image()
                            ->multiple()
                            ->appendFiles()
                            ->reorderable()
                            ->maxFiles(10)
                            ->panelLayout('grid')
                            ->imagePreviewHeight('130')
                            ->openable()
                            ->downloadable()
                            ->disk('public')
                            ->visibility('public')
                            ->directory('products/gallery')
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp', 'image/gif'])
                            ->maxSize(10240)
                            ->fetchFileInformation(false)
                            ->columnSpanFull(),
                    ]),
                Section::make('Product Colors (with Color Picker & Color-wise Image)')
                    ->description('Add available colors and upload a specific photo for each color. Clicking a color on the product page will show its photo.')
                    ->columnSpanFull()
                    ->schema([
                        Repeater::make('colors')
                            ->label('')
                            ->columns(3)
                            ->addActionLabel('Add Color')
                            ->reorderable()
                            ->schema([
                                TextInput::make('name')
                                    ->label('Color Name')
                                    ->required()
                                    ->placeholder('e.g. Midnight Black'),
                                ColorPicker::make('hex')
                                    ->label('Color Swatch')
                                    ->required()
                                    ->default('#0f172a'),
                                FileUpload::make('image')
                                    ->label('Color Image (Optional)')
                                    ->image()
                                    ->disk('public')
                                    ->visibility('public')
                                    ->directory('products/colors')
                                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp', 'image/gif'])
                                    ->maxSize(10240)
                                    ->fetchFileInformation(false)
                                    ->imagePreviewHeight('100')
                                    ->openable()
                                    ->downloadable(),
                            ])
                            ->columnSpanFull(),
                    ]),
                Section::make('Product Sizes (with Size-wise Image)')
                    ->description('Add available sizes / capacities / variants (e.g. 58mm, 80mm, 14 inch, 16GB/512GB, M, L, XL) and optional photo per size.')
                    ->columnSpanFull()
                    ->schema([
                        Repeater::make('sizes')
                            ->label('')
                            ->columns(2)
                            ->addActionLabel('Add Size')
                            ->reorderable()
                            ->schema([
                                TextInput::make('name')
                                    ->label('Size Name')
                                    ->required()
                                    ->placeholder('e.g. 80mm / L / 16GB-512GB'),
                                FileUpload::make('image')
                                    ->label('Size Image (Optional)')
                                    ->image()
                                    ->disk('public')
                                    ->visibility('public')
                                    ->directory('products/sizes')
                                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp', 'image/gif'])
                                    ->maxSize(10240)
                                    ->fetchFileInformation(false)
                                    ->imagePreviewHeight('100')
                                    ->openable()
                                    ->downloadable(),
                            ])
                            ->columnSpanFull(),
                    ]),
                Section::make('Color + Size Combination Images (Optional Override)')
                    ->description('If a specific Color + Size combination has its own unique photo (e.g. Black + 80mm), add it here. Matches take priority over individual color/size photos.')
                    ->collapsible()
                    ->collapsed()
                    ->columnSpanFull()
                    ->schema([
                        Repeater::make('variants')
                            ->label('')
                            ->columns(3)
                            ->addActionLabel('Add Combination Image')
                            ->reorderable()
                            ->schema([
                                TextInput::make('color')
                                    ->label('Color Name')
                                    ->placeholder('Exact name from Colors above'),
                                TextInput::make('size')
                                    ->label('Size Name')
                                    ->placeholder('Exact name from Sizes above'),
                                FileUpload::make('image')
                                    ->label('Combination Image')
                                    ->image()
                                    ->required()
                                    ->disk('public')
                                    ->visibility('public')
                                    ->directory('products/variants')
                                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp', 'image/gif'])
                                    ->maxSize(10240)
                                    ->fetchFileInformation(false)
                                    ->imagePreviewHeight('100')
                                    ->openable()
                                    ->downloadable(),
                            ])
                            ->columnSpanFull(),
                    ]),
                Section::make('Tech Specifications')
                    ->columnSpanFull()
                    ->schema([
                        KeyValue::make('specs')
                            ->keyLabel('Specification')
                            ->valueLabel('Value')
                            ->addActionLabel('Add specification')
                            ->reorderable()
                            ->columnSpanFull(),
                    ]),
                Section::make('SEO Meta Settings')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('meta_title')->label('Meta Title')->maxLength(160),
                        TextInput::make('focus_keyword')->label('Focus Keyword')->maxLength(120),
                        Textarea::make('meta_description')->label('Meta Description')->rows(2)->columnSpanFull(),
                        Textarea::make('meta_keywords')->label('Meta Keywords')->rows(2)->columnSpanFull(),
                    ]),
            ]);
    }
}
