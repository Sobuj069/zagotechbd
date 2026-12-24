<?php

namespace App\Filament\Resources\Drivers\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class DriverForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Printer / Hardware Driver Details')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('title')
                            ->label('Driver Title')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('e.g. Xprinter XP-365B Thermal Driver')
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (Set $set, ?string $state) => $set('slug', Str::slug((string) $state))),
                        TextInput::make('slug')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),
                        Select::make('brand_id')
                            ->relationship('brand', 'name')
                            ->searchable()
                            ->preload(),
                        Select::make('category_id')
                            ->relationship('category', 'name')
                            ->searchable()
                            ->preload(),
                        TextInput::make('model_number')
                            ->label('Printer / Device Model')
                            ->placeholder('e.g. XP-365B / L3210 / LBP2900'),
                        TextInput::make('version')
                            ->placeholder('e.g. v8.2.1'),
                        TextInput::make('os_support')
                            ->label('Supported OS')
                            ->placeholder('e.g. Windows 10/11 (64-bit), macOS'),
                        TextInput::make('file_size')
                            ->label('File Size')
                            ->placeholder('e.g. 24 MB'),
                        Textarea::make('description')
                            ->rows(2)
                            ->columnSpanFull(),
                        TextInput::make('sort_order')
                            ->numeric()
                            ->default(0)
                            ->required(),
                        Toggle::make('is_active')
                            ->label('Published / Visible on Site')
                            ->default(true),
                    ]),

                Section::make('Driver File Upload or External Download Link')
                    ->description('Upload a driver archive/installer directly OR paste a Google Drive / official manufacturer download link.')
                    ->columns(1)
                    ->columnSpanFull()
                    ->schema([
                        FileUpload::make('file_path')
                            ->label('Upload Driver File (.zip, .exe, .msi, .pdf, .rar, .dmg)')
                            ->disk('public')
                            ->visibility('public')
                            ->directory('drivers')
                            ->preserveFilenames()
                            ->maxSize(51200)
                            ->fetchFileInformation(false)
                            ->downloadable()
                            ->helperText('Max 50 MB. For larger drivers, paste an external Google Drive / official link below.'),
                        TextInput::make('external_url')
                            ->label('OR External Download URL (Google Drive / Official Link)')
                            ->maxLength(1000)
                            ->placeholder('https://drive.google.com/...'),
                    ]),
            ]);
    }
}
