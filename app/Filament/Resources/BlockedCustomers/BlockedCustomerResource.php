<?php

namespace App\Filament\Resources\BlockedCustomers;

use App\Filament\Resources\BlockedCustomers\Pages\CreateBlockedCustomer;
use App\Filament\Resources\BlockedCustomers\Pages\EditBlockedCustomer;
use App\Filament\Resources\BlockedCustomers\Pages\ListBlockedCustomers;
use App\Filament\Resources\BlockedCustomers\Schemas\BlockedCustomerForm;
use App\Filament\Resources\BlockedCustomers\Tables\BlockedCustomersTable;
use App\Models\BlockedCustomer;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class BlockedCustomerResource extends Resource
{
    protected static ?string $model = BlockedCustomer::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedNoSymbol;

    protected static string|UnitEnum|null $navigationGroup = 'Growth & SEO';

    protected static ?int $navigationSort = 4;

    protected static ?string $navigationLabel = 'Blocklist';

    protected static ?string $modelLabel = 'Blocked Entry';

    protected static ?string $pluralModelLabel = 'Blocklist';

    public static function form(Schema $schema): Schema
    {
        return BlockedCustomerForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BlockedCustomersTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListBlockedCustomers::route('/'),
            'create' => CreateBlockedCustomer::route('/create'),
            'edit' => EditBlockedCustomer::route('/{record}/edit'),
        ];
    }
}
