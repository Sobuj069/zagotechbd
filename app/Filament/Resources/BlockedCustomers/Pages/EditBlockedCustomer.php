<?php

namespace App\Filament\Resources\BlockedCustomers\Pages;

use App\Filament\Resources\BlockedCustomers\BlockedCustomerResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditBlockedCustomer extends EditRecord
{
    protected static string $resource = BlockedCustomerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
