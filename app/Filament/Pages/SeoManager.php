<?php

namespace App\Filament\Pages;

use App\Models\SiteSetting;
use App\Services\SeoService;
use BackedEnum;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

class SeoManager extends Page implements HasSchemas
{
    use InteractsWithSchemas;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMagnifyingGlassCircle;

    protected static string|UnitEnum|null $navigationGroup = 'Growth & SEO';

    protected static ?int $navigationSort = 5;

    protected static ?string $navigationLabel = 'SEO Manager';

    protected static ?string $title = 'SEO Manager & Tracking Pixels';

    protected string $view = 'filament.pages.seo-manager';

    /**
     * @var array<string, mixed>|null
     */
    public ?array $data = [];

    public function mount(): void
    {
        $settings = app(SeoService::class)->getSettings();
        $settings['seo_schema_enabled'] = ($settings['seo_schema_enabled'] ?? '1') === '1';
        $this->form->fill($settings);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->statePath('data')
            ->columns(1)
            ->components([
                Section::make('Global Meta Tags & OpenGraph')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('seo_home_title')
                            ->label('Homepage Meta Title')
                            ->required()
                            ->maxLength(160)
                            ->columnSpanFull(),
                        Textarea::make('seo_home_description')
                            ->label('Homepage Meta Description')
                            ->rows(3)
                            ->maxLength(320)
                            ->columnSpanFull(),
                        Textarea::make('seo_home_keywords')
                            ->label('Meta Keywords (comma separated)')
                            ->rows(2)
                            ->columnSpanFull(),
                        TextInput::make('seo_title_suffix')->label('Title Suffix'),
                        TextInput::make('seo_organization_name')->label('Organization Name'),
                        TextInput::make('seo_default_og_image')
                            ->label('Default OG Image Path/URL')
                            ->placeholder('images/banners/hero-gaming.jpg'),
                        TextInput::make('seo_price_range')
                            ->label('Price Range (Schema)')
                            ->placeholder('৳500 - ৳300000'),
                        Toggle::make('seo_schema_enabled')
                            ->label('Enable JSON-LD Structured Data (Store, WebSite, Product, Reviews)'),
                    ]),

                Section::make('Search Console & Tracking Pixels')
                    ->columns(3)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('seo_google_verification')->label('Google Verification Meta Code'),
                        TextInput::make('seo_bing_verification')->label('Bing Verification Meta Code'),
                        TextInput::make('seo_facebook_domain_verification')->label('Facebook Domain Verification'),
                        TextInput::make('seo_ga4_id')->label('Google Analytics 4 (G-XXXX)'),
                        TextInput::make('seo_gtm_id')->label('Google Tag Manager (GTM-XXXX)'),
                        TextInput::make('seo_fb_pixel_id')->label('Meta / Facebook Pixel ID'),
                    ]),

                Section::make('Dynamic robots.txt Editor')
                    ->columnSpanFull()
                    ->schema([
                        Textarea::make('seo_robots_txt')
                            ->label('robots.txt Content')
                            ->rows(8)
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public function save(): void
    {
        SiteSetting::setMany($this->form->getState());
        app(SeoService::class)->clearCache();

        Notification::make()
            ->title('SEO settings saved & sitemap cache cleared!')
            ->success()
            ->send();
    }
}
