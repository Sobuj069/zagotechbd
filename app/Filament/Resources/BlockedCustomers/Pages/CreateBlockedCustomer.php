<?php

namespace App\Filament\Resources\BlockedCustomers\Pages;

use App\Filament\Resources\BlockedCustomers\BlockedCustomerResource;
use Filament\Resources\Pages\CreateRecord;

class CreateBlockedCustomer extends CreateRecord
{
    protected static string $resource = BlockedCustomerResource::class;
}
