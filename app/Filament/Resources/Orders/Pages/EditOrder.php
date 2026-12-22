<?php

namespace App\Filament\Resources\Orders\Pages;

use App\Filament\Resources\Orders\OrderResource;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditOrder extends EditRecord
{
    protected static string $resource = OrderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('print_label')
                ->label('Print Label')
                ->icon('heroicon-o-printer')
                ->color('info')
                ->url(fn (): string => route('admin.orders.labels', ['ids' => $this->record->id]))
                ->openUrlInNewTab(),
            DeleteAction::make(),
        ];
    }
}
