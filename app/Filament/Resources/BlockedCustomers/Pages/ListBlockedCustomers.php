<?php

namespace App\Filament\Resources\BlockedCustomers\Pages;

use App\Filament\Resources\BlockedCustomers\BlockedCustomerResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListBlockedCustomers extends ListRecords
{
    protected static string $resource = BlockedCustomerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
