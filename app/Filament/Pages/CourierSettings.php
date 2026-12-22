<?php

namespace App\Filament\Pages;

use App\Models\SiteSetting;
use App\Services\PathaoService;
use App\Services\SteadfastService;
use BackedEnum;
use Filament\Forms\Components\Select;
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

class CourierSettings extends Page implements HasSchemas
{
    use InteractsWithSchemas;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTruck;

    protected static string|UnitEnum|null $navigationGroup = 'Sales';

    protected static ?int $navigationSort = 2;

    protected static ?string $title = 'Courier Settings (Steadfast & Pathao)';

    protected static ?string $navigationLabel = 'Courier Settings';

    protected string $view = 'filament.pages.courier-settings';

    /**
     * @var array<string, mixed>|null
     */
    public ?array $data = [];

    public bool $steadfastActive = false;

    public bool $pathaoActive = false;

    /**
     * @var array<int, array<string, mixed>>
     */
    public array $pathaoStores = [];

    public function mount(): void
    {
        $settings = SiteSetting::allCached();
        $settings['steadfast_enabled'] = SiteSetting::bool('steadfast_enabled', false);
        $settings['pathao_enabled'] = SiteSetting::bool('pathao_enabled', false);

        $this->form->fill($settings);
        $this->refreshStatus();
    }

    public function refreshStatus(): void
    {
        $this->steadfastActive = app(SteadfastService::class)->isEnabled();
        $this->pathaoActive = app(PathaoService::class)->isEnabled();
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->statePath('data')
            ->columns(1)
            ->components([
                Section::make('Default Courier')
                    ->description('Save API credentials below to automatically activate Steadfast and/or Pathao in the Orders list.')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        Select::make('courier_default')
                            ->label('Default 1-Click Courier')
                            ->options([
                                '' => 'Auto (First Active Courier)',
                                'steadfast' => 'Steadfast Courier',
                                'pathao' => 'Pathao Courier',
                            ])
                            ->helperText('Used for bulk courier dispatch from the Orders table.'),
                    ]),

                Section::make('Steadfast Courier API')
                    ->description('Get your API Key & Secret Key from Steadfast Merchant Portal → Settings → API.')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        Toggle::make('steadfast_enabled')
                            ->label('Enable Steadfast')
                            ->helperText('Auto-enabled when API Key and Secret Key are saved.')
                            ->columnSpanFull(),
                        TextInput::make('steadfast_api_key')
                            ->label('Steadfast API Key')
                            ->placeholder('Paste API Key'),
                        TextInput::make('steadfast_secret_key')
                            ->label('Steadfast Secret Key')
                            ->password()
                            ->revealable()
                            ->placeholder('Paste Secret Key'),
                        TextInput::make('steadfast_base_url')
                            ->label('API Base URL')
                            ->default('https://portal.packzy.com/api/v1')
                            ->columnSpanFull(),
                    ]),

                Section::make('Pathao Courier API')
                    ->description('Get your Client ID & Client Secret from Pathao Merchant Portal → Developer API.')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        Toggle::make('pathao_enabled')
                            ->label('Enable Pathao')
                            ->helperText('Auto-enabled when Client ID, Secret, Email & Password are saved.')
                            ->columnSpanFull(),
                        Select::make('pathao_environment')
                            ->label('Environment')
                            ->options([
                                'sandbox' => 'Sandbox (Testing)',
                                'production' => 'Production (Live)',
                            ])
                            ->default('sandbox')
                            ->required(),
                        TextInput::make('pathao_store_id')
                            ->label('Pathao Store ID')
                            ->numeric()
                            ->placeholder('Optional — auto-detected on test'),
                        TextInput::make('pathao_client_id')
                            ->label('Client ID')
                            ->placeholder('Pathao Client ID'),
                        TextInput::make('pathao_client_secret')
                            ->label('Client Secret')
                            ->password()
                            ->revealable()
                            ->placeholder('Pathao Client Secret'),
                        TextInput::make('pathao_client_email')
                            ->label('Merchant Login Email')
                            ->email()
                            ->placeholder('merchant@example.com'),
                        TextInput::make('pathao_client_password')
                            ->label('Merchant Login Password')
                            ->password()
                            ->revealable()
                            ->placeholder('Account password'),
                        TextInput::make('pathao_default_city_id')
                            ->label('Default City ID')
                            ->numeric()
                            ->default(1)
                            ->helperText('1 = Dhaka (used for instant 1-click dispatch).'),
                        TextInput::make('pathao_default_zone_id')
                            ->label('Default Zone ID')
                            ->numeric()
                            ->default(1)
                            ->helperText('Fallback zone ID for instant 1-click dispatch.'),
                    ]),
            ]);
    }

    public function save(): void
    {
        $state = $this->form->getState();

        // Auto-enable a courier as soon as its required credentials are provided.
        $hasSteadfastCreds = trim((string) ($state['steadfast_api_key'] ?? '')) !== ''
            && trim((string) ($state['steadfast_secret_key'] ?? '')) !== '';
        if ($hasSteadfastCreds && ! empty($state['steadfast_api_key']) && ! SiteSetting::bool('steadfast_enabled', false)) {
            $state['steadfast_enabled'] = true;
        }

        $hasPathaoCreds = trim((string) ($state['pathao_client_id'] ?? '')) !== ''
            && trim((string) ($state['pathao_client_secret'] ?? '')) !== ''
            && trim((string) ($state['pathao_client_email'] ?? '')) !== ''
            && trim((string) ($state['pathao_client_password'] ?? '')) !== '';
        if ($hasPathaoCreds && ! SiteSetting::bool('pathao_enabled', false)) {
            $state['pathao_enabled'] = true;
        }

        SiteSetting::setMany($state);

        $state['steadfast_enabled'] = SiteSetting::bool('steadfast_enabled', false);
        $state['pathao_enabled'] = SiteSetting::bool('pathao_enabled', false);
        $this->form->fill($state);
        $this->refreshStatus();

        Notification::make()
            ->title('Courier settings saved!')
            ->body('Configured couriers are now automatically available for 1-click dispatch in Orders.')
            ->success()
            ->send();
    }

    public function testSteadfast(): void
    {
        $state = $this->form->getState();
        $result = app(SteadfastService::class)->testConnection([
            'api_key' => $state['steadfast_api_key'] ?? '',
            'secret_key' => $state['steadfast_secret_key'] ?? '',
            'base_url' => $state['steadfast_base_url'] ?? null,
        ]);

        Notification::make()
            ->title($result['success'] ? 'Steadfast Connected!' : 'Steadfast Connection Failed')
            ->body($result['message'])
            ->{$result['success'] ? 'success' : 'danger'}()
            ->send();
    }

    public function testPathao(): void
    {
        $state = $this->form->getState();
        $result = app(PathaoService::class)->testConnection([
            'environment' => $state['pathao_environment'] ?? 'sandbox',
            'client_id' => $state['pathao_client_id'] ?? '',
            'client_secret' => $state['pathao_client_secret'] ?? '',
            'email' => $state['pathao_client_email'] ?? '',
            'password' => $state['pathao_client_password'] ?? '',
        ]);

        $this->pathaoStores = $result['stores'] ?? [];

        if ($result['success'] && empty($state['pathao_store_id']) && ! empty($this->pathaoStores[0]['store_id'])) {
            $state['pathao_store_id'] = (string) $this->pathaoStores[0]['store_id'];
            $this->form->fill($state);
        }

        Notification::make()
            ->title($result['success'] ? 'Pathao Connected!' : 'Pathao Connection Failed')
            ->body($result['message'])
            ->{$result['success'] ? 'success' : 'danger'}()
            ->send();
    }
}
