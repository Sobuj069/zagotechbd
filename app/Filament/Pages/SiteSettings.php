<?php

namespace App\Filament\Pages;

use App\Models\Category;
use App\Models\SiteSetting;
use BackedEnum;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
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

class SiteSettings extends Page implements HasSchemas
{
    use InteractsWithSchemas;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static string|UnitEnum|null $navigationGroup = 'Website Content';

    protected static ?int $navigationSort = 3;

    protected static ?string $title = 'Site Settings & Sections';

    protected static ?string $navigationLabel = 'Site Settings';

    protected string $view = 'filament.pages.site-settings';

    /**
     * @var array<string, mixed>|null
     */
    public ?array $data = [];

    public function mount(): void
    {
        $settings = SiteSetting::allCached();
        $settings['show_usp_strip'] = SiteSetting::bool('show_usp_strip');
        $settings['show_cookie_banner'] = SiteSetting::bool('show_cookie_banner');
        $settings['show_top_categories'] = SiteSetting::bool('show_top_categories');
        $settings['show_collections'] = SiteSetting::bool('show_collections');
        $settings['show_top_brands'] = SiteSetting::bool('show_top_brands');
        $settings['show_showrooms'] = SiteSetting::bool('show_showrooms');
        $settings['usp_items'] = SiteSetting::uspItems();
        $settings['home_sections'] = SiteSetting::homeSections();

        $this->form->fill($settings);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->statePath('data')
            ->columns(1)
            ->components([
                Section::make('Logo, Favicon & Theme Colors')
                    ->description('Upload your brand logo and customize your storefront colors live.')
                    ->columns(3)
                    ->columnSpanFull()
                    ->schema([
                        FileUpload::make('site_logo')
                            ->label('Website Logo (Header & Footer)')
                            ->image()
                            ->disk('public')
                            ->visibility('public')
                            ->directory('settings')
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp', 'image/svg+xml'])
                            ->maxSize(5120)
                            ->fetchFileInformation(false)
                            ->imagePreviewHeight('70'),
                        FileUpload::make('site_favicon')
                            ->label('Browser Favicon')
                            ->image()
                            ->disk('public')
                            ->visibility('public')
                            ->directory('settings')
                            ->acceptedFileTypes(['image/png', 'image/jpeg', 'image/x-icon', 'image/svg+xml', 'image/webp'])
                            ->maxSize(2048)
                            ->fetchFileInformation(false)
                            ->imagePreviewHeight('50'),
                        TextInput::make('site_name')
                            ->label('Brand Wordmark (Fallback)')
                            ->required(),
                        ColorPicker::make('theme_primary_color')
                            ->label('Primary Theme Color')
                            ->default('#0E94C4'),
                        ColorPicker::make('theme_primary_dark')
                            ->label('Hover / Dark Accent Color')
                            ->default('#0A78A0'),
                        ColorPicker::make('theme_header_bg')
                            ->label('Header & Footer Background')
                            ->default('#0B2F56'),
                    ]),

                Section::make('Contact Info & WhatsApp Chat Button')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('site_tagline')
                            ->label('Site Tagline'),
                        TextInput::make('hotline')
                            ->label('Hotline Phone')
                            ->required(),
                        TextInput::make('support_email')
                            ->label('Support Email')
                            ->email()
                            ->required(),
                        TextInput::make('whatsapp')
                            ->label('WhatsApp Number (for Chat Button)')
                            ->placeholder('e.g. 01711000810 or +8801711000810')
                            ->helperText('Clicking the floating bottom-right Chat button opens this WhatsApp number.'),
                        TextInput::make('whatsapp_message')
                            ->label('Default WhatsApp Message')
                            ->placeholder('Assalamu Alaikum! I need help with an order.')
                            ->columnSpanFull(),
                        TextInput::make('footer_copyright')
                            ->label('Footer Note / Disclaimer'),
                        Textarea::make('head_office')
                            ->label('Head Office Address')
                            ->rows(2)
                            ->columnSpanFull(),
                    ]),

                Section::make('Homepage Sections Visibility & Titles')
                    ->columns(3)
                    ->columnSpanFull()
                    ->schema([
                        Toggle::make('show_usp_strip')->label('Show USP / Trust Strip'),
                        Toggle::make('show_cookie_banner')->label('Show Cookie Consent Banner'),
                        Toggle::make('show_top_categories')->label('Show Top Categories'),
                        Toggle::make('show_collections')->label('Show Collections Grid'),
                        Toggle::make('show_top_brands')->label('Show Top Brands Strip'),
                        Toggle::make('show_showrooms')->label('Show SEO & Showrooms'),
                        TextInput::make('section_categories_title')->label('Categories Section Title')->required(),
                        TextInput::make('section_collections_title')->label('Collections Section Title')->required(),
                        TextInput::make('section_brands_title')->label('Brands Section Title')->required(),
                    ]),

                Section::make('Homepage Dynamic Rows (Now Managed in Products)')
                    ->description('Create, reorder, delete, and assign specific products to any homepage section directly from Catalog → Products → "Page Sections (Add / Reorder)". Rows here stay as a fallback only.')
                    ->collapsible()
                    ->collapsed()
                    ->columnSpanFull()
                    ->schema([
                        Repeater::make('home_sections')
                            ->label('')
                            ->columns(4)
                            ->addActionLabel('+ Add Homepage Row')
                            ->reorderable()
                            ->schema([
                                TextInput::make('title')
                                    ->label('Row Title')
                                    ->required()
                                    ->placeholder('e.g. Best Selling'),
                                Select::make('type')
                                    ->label('Product Source')
                                    ->options([
                                        'best_selling' => 'Best Selling',
                                        'discounted' => 'Discounted Items',
                                        'featured' => 'Suggested / Featured',
                                        'top_rated' => 'Customer Favorites (Top Rated)',
                                        'latest' => 'New Arrivals (Latest)',
                                        'category' => 'Specific Category',
                                    ])
                                    ->default('featured')
                                    ->required(),
                                Select::make('category_slug')
                                    ->label('Category (if Category source)')
                                    ->options(fn (): array => Category::query()->orderBy('name')->pluck('name', 'slug')->all())
                                    ->searchable()
                                    ->placeholder('All categories'),
                                TextInput::make('limit')
                                    ->label('Max Products')
                                    ->numeric()
                                    ->default(6)
                                    ->minValue(2)
                                    ->maxValue(24)
                                    ->required(),
                                Toggle::make('is_active')
                                    ->label('Visible')
                                    ->default(true)
                                    ->columnSpanFull(),
                            ])
                            ->columnSpanFull(),
                    ]),

                Section::make('USP / Trust Strip Items')
                    ->columnSpanFull()
                    ->schema([
                        Repeater::make('usp_items')
                            ->label('')
                            ->columns(3)
                            ->addActionLabel('Add USP item')
                            ->reorderable()
                            ->schema([
                                Select::make('icon')
                                    ->options([
                                        'phone' => 'Phone / Hotline',
                                        'support' => 'Support / Headset',
                                        'card' => 'Card / EMI',
                                        'truck' => 'Delivery / Truck',
                                        'shield' => 'Warranty / Shield',
                                    ])
                                    ->default('shield')
                                    ->required(),
                                TextInput::make('desktop_label')
                                    ->label('Desktop Text')
                                    ->required(),
                                TextInput::make('mobile_label')
                                    ->label('Mobile Text')
                                    ->required(),
                            ])
                            ->columnSpanFull(),
                    ]),

                Section::make('Shipping Rates & Free Delivery')
                    ->columns(3)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('free_shipping_threshold')
                            ->label('Free Dhaka Delivery Min (Tk)')
                            ->numeric()
                            ->prefix('৳')
                            ->required(),
                        TextInput::make('shipping_dhaka')
                            ->label('Inside Dhaka Fee (Tk)')
                            ->numeric()
                            ->prefix('৳')
                            ->required(),
                        TextInput::make('shipping_outside')
                            ->label('Outside Dhaka Fee (Tk)')
                            ->numeric()
                            ->prefix('৳')
                            ->required(),
                    ]),

                Section::make('SEO Intro Section (Above Footer)')
                    ->columns(1)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('seo_heading')
                            ->label('SEO Heading')
                            ->required(),
                        Textarea::make('seo_description')
                            ->label('SEO Paragraph')
                            ->rows(3),
                    ]),

                Section::make('Social Media Links')
                    ->description('Paste your full profile URLs. Original colored icons appear automatically in the footer.')
                    ->columns(3)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('facebook_url')->label('Facebook Page URL')->placeholder('https://facebook.com/...'),
                        TextInput::make('youtube_url')->label('YouTube Channel URL')->placeholder('https://youtube.com/@...'),
                        TextInput::make('instagram_url')->label('Instagram URL')->placeholder('https://instagram.com/...'),
                        TextInput::make('tiktok_url')->label('TikTok URL')->placeholder('https://tiktok.com/@...'),
                        TextInput::make('linkedin_url')->label('LinkedIn URL')->placeholder('https://linkedin.com/company/...'),
                        TextInput::make('x_url')->label('X (Twitter) URL')->placeholder('https://x.com/...'),
                    ]),
            ]);
    }

    public function save(): void
    {
        $state = $this->form->getState();
        SiteSetting::setMany($state);

        Notification::make()
            ->title('Website settings saved!')
            ->body('All homepage, header, footer, and shipping updates are now live.')
            ->success()
            ->send();
    }
}
