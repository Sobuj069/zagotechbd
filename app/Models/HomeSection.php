<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

#[Fillable([
    'title',
    'slug',
    'type',
    'category_slug',
    'limit',
    'sort_order',
    'is_active',
])]
class HomeSection extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'limit' => 'integer',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function typeOptions(): array
    {
        return [
            'manual' => 'Manual (Only Assigned Products)',
            'best_selling' => 'Best Selling (+ Assigned First)',
            'discounted' => 'Discounted Deals (+ Assigned First)',
            'featured' => 'Suggested / Featured (+ Assigned First)',
            'top_rated' => 'Customer Favorites (+ Assigned First)',
            'latest' => 'New Arrivals / Latest (+ Assigned First)',
            'category' => 'Specific Category (+ Assigned First)',
        ];
    }

    public static function makeUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'section';
        $slug = $base;
        $counter = 2;

        while (static::query()
            ->where('slug', $slug)
            ->when($ignoreId !== null, fn (Builder $query) => $query->whereKeyNot($ignoreId))
            ->exists()) {
            $slug = $base.'-'.$counter;
            $counter++;
        }

        return $slug;
    }

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'home_section_product')
            ->withPivot('sort_order')
            ->orderBy('home_section_product.sort_order')
            ->orderBy('products.id');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    /**
     * Resolve display URL for "See all" link on homepage.
     */
    public function viewAllUrl(): string
    {
        return match ($this->type) {
            'discounted' => route('shop.index', ['sort' => 'price_asc']),
            'latest' => route('shop.index', ['sort' => 'latest']),
            'category' => $this->category_slug ? route('shop.index', ['category' => $this->category_slug]) : route('shop.index'),
            default => route('shop.index', ['sort' => 'featured']),
        };
    }

    /**
     * Resolve products for storefront homepage row:
     * manually assigned products appear first, then remaining slots fill from the section type (unless manual).
     *
     * @return Collection<int, Product>
     */
    public function resolveProducts(): Collection
    {
        $limit = max(1, min(24, (int) ($this->limit ?: 6)));

        $pinned = $this->relationLoaded('products')
            ? $this->products->where('is_active', true)->values()
            : $this->products()->active()->with(['category', 'brand'])->get();

        $pinned = $pinned->take($limit)->values();

        if ($this->type === 'manual' || $pinned->count() >= $limit) {
            return $pinned;
        }

        $remaining = $limit - $pinned->count();
        $excludeIds = $pinned->pluck('id')->all();

        $query = Product::query()
            ->active()
            ->with(['category', 'brand'])
            ->when($excludeIds !== [], fn (Builder $q) => $q->whereNotIn('id', $excludeIds));

        $auto = match ($this->type) {
            'best_selling' => $this->resolveBestSelling($query, $remaining),
            'discounted' => $query
                ->whereNotNull('compare_price')
                ->whereColumn('compare_price', '>', 'price')
                ->latest()
                ->limit($remaining)
                ->get(),
            'top_rated' => Schema::hasTable('product_reviews')
                ? $query->withCount(['approvedReviews'])->orderByDesc('approved_reviews_count')->orderByDesc('is_featured')->limit($remaining)->get()
                : $query->orderByDesc('is_featured')->limit($remaining)->get(),
            'category' => $this->category_slug
                ? $query->whereHas('category', fn (Builder $q) => $q->where('slug', $this->category_slug))->latest()->limit($remaining)->get()
                : $query->latest()->limit($remaining)->get(),
            'latest' => $query->latest()->limit($remaining)->get(),
            default => $query->orderByDesc('is_featured')->latest()->limit($remaining)->get(),
        };

        return $pinned->concat($auto)->take($limit)->values();
    }

    /**
     * @return Collection<int, Product>
     */
    private function resolveBestSelling(Builder $baseQuery, int $limit): Collection
    {
        if (! Schema::hasTable('order_items')) {
            return $baseQuery->orderByDesc('is_featured')->latest()->limit($limit)->get();
        }

        $soldIds = DB::table('order_items')
            ->select('product_id', DB::raw('SUM(quantity) as total_qty'))
            ->whereNotNull('product_id')
            ->groupBy('product_id')
            ->orderByDesc('total_qty')
            ->limit($limit + 10)
            ->pluck('product_id')
            ->all();

        if ($soldIds === []) {
            return $baseQuery->orderByDesc('is_featured')->latest()->limit($limit)->get();
        }

        return (clone $baseQuery)
            ->whereIn('id', $soldIds)
            ->get()
            ->sortBy(function (Product $p) use ($soldIds): int {
                $idx = array_search($p->id, $soldIds, true);

                return $idx !== false ? $idx : 999;
            })
            ->take($limit)
            ->values();
    }
}
