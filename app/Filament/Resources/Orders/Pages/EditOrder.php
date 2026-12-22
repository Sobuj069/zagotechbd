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
                ->color('gray')
                ->url(fn (): string => route('admin.orders.labels', ['ids' => $this->record->id]))
                ->openUrlInNewTab(),
            Action::make('print_invoice')
                ->label('Print Invoice (A4/A5)')
                ->icon('heroicon-o-document-text')
                ->color('info')
                ->url(fn (): string => route('admin.orders.invoices', ['ids' => $this->record->id, 'paper' => 'a4']))
                ->openUrlInNewTab(),
            DeleteAction::make(),
        ];
    }
}
