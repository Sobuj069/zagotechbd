<?php

namespace App\Filament\Resources\SitePages\Schemas;

use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class SitePageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Page Details')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('title')
                            ->label('Page Title')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('e.g. About Us, Warranty Policy')
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (Set $set, ?string $state) => $set('slug', Str::slug((string) $state))),
                        TextInput::make('slug')
                            ->label('URL Slug')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true)
                            ->helperText('Opens at /page/your-slug'),
                        Select::make('section')
                            ->label('Footer Column')
                            ->options([
                                'company' => 'Company',
                                'policies' => 'Policies & Help',
                                'none' => 'Hidden from Footer (Direct URL only)',
                            ])
                            ->default('policies')
                            ->required(),
                        TextInput::make('sort_order')
                            ->label('Sort Order')
                            ->numeric()
                            ->default(1)
                            ->required(),
                        Toggle::make('show_in_footer')
                            ->label('Show in Footer')
                            ->default(true),
                        Toggle::make('is_active')
                            ->label('Published / Active')
                            ->default(true),
                    ]),

                Section::make('Page Content')
                    ->columns(1)
                    ->columnSpanFull()
                    ->schema([
                        RichEditor::make('content')
                            ->label('Content (Headings, Bold, Lists, Links)')
                            ->columnSpanFull(),
                    ]),

                Section::make('SEO Meta (Optional)')
                    ->columns(1)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('meta_title')
                            ->label('Meta Title')
                            ->maxLength(160),
                        Textarea::make('meta_description')
                            ->label('Meta Description')
                            ->rows(2)
                            ->maxLength(320),
                    ]),
            ]);
    }
}
