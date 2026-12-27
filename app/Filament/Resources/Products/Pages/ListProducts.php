<?php

namespace App\Filament\Resources\Products\Pages;

use App\Filament\Resources\Products\ProductResource;
use App\Models\HomeSection;
use App\Models\Product;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Schema;

class ListProducts extends ListRecords
{
    protected static string $resource = ProductResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }

    /**
     * @return array<string, Tab>
     */
    public function getTabs(): array
    {
        if (! Schema::hasTable('home_sections')) {
            return [];
        }

        $sections = HomeSection::query()
            ->ordered()
            ->withCount('products')
            ->get();

        if ($sections->isEmpty()) {
            return [];
        }

        $tabs = [
            'all' => Tab::make('All Products')
                ->badge(Product::query()->count()),
        ];

        foreach ($sections as $section) {
            $label = $section->is_active ? $section->title : $section->title.' (Hidden)';
            $tabs['section_'.$section->id] = Tab::make($label)
                ->badge($section->products_count)
                ->badgeColor($section->is_active ? 'primary' : 'gray')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->whereHas(
                    'homeSections',
                    fn (Builder $sectionQuery): Builder => $sectionQuery->where('home_sections.id', $section->id),
                ));
        }

        return $tabs;
    }
}
