<?php

namespace App\Filament\Pages;

use App\Services\AnalyticsService;
use BackedEnum;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

class TrafficAnalytics extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChartBarSquare;

    protected static string|UnitEnum|null $navigationGroup = 'Growth & SEO';

    protected static ?int $navigationSort = 1;

    protected static ?string $navigationLabel = 'Traffic & Funnel';

    protected static ?string $title = 'Traffic & Conversion Funnel';

    protected string $view = 'filament.pages.traffic-analytics';

    public int $days = 30;

    /**
     * @var array<string, mixed>
     */
    public array $report = [];

    public function mount(): void
    {
        $this->loadReport();
    }

    public function setRange(int $days): void
    {
        $this->days = $days;
        $this->loadReport();
    }

    public function purgeBots(): void
    {
        $removed = app(AnalyticsService::class)->purgeBotSessions();
        $this->loadReport();

        Notification::make()
            ->title("Purged {$removed} bot session(s)")
            ->success()
            ->send();
    }

    public function markLead(int $sessionId, string $status): void
    {
        if (app(AnalyticsService::class)->updateLeadStatus($sessionId, $status)) {
            $this->loadReport();
            Notification::make()
                ->title('Lead marked as '.ucfirst($status))
                ->success()
                ->send();
        }
    }

    public function loadReport(): void
    {
        $this->report = app(AnalyticsService::class)->getReport($this->days === -1 ? null : $this->days);
    }
}
