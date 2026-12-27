<?php

namespace App\Models;

use App\Services\BarcodeService;
use Database\Factories\ProductFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

#[Fillable([
    'category_id',
    'brand_id',
    'name',
    'slug',
    'sku',
    'barcode',
    'short_description',
    'description',
    'specs',
    'colors',
    'price',
    'compare_price',
    'stock',
    'thumbnail',
    'gallery',
    'warranty',
    'is_featured',
    'is_active',
    'meta_title',
    'meta_description',
    'meta_keywords',
    'focus_keyword',
])]
class Product extends Model
{
    /** @use HasFactory<ProductFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'specs' => 'array',
            'colors' => 'array',
            'gallery' => 'array',
            'price' => 'decimal:2',
            'compare_price' => 'decimal:2',
            'stock' => 'integer',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(ProductReview::class);
    }

    public function approvedReviews(): HasMany
    {
        return $this->hasMany(ProductReview::class)->where('is_approved', true)->latest();
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function discountPercent(): ?int
    {
        if (! $this->compare_price || (float) $this->compare_price <= (float) $this->price) {
            return null;
        }

        return (int) round((((float) $this->compare_price - (float) $this->price) / (float) $this->compare_price) * 100);
    }

    public function thumbnailUrl(): ?string
    {
        if ($this->thumbnail) {
            if (str_starts_with($this->thumbnail, 'http://') || str_starts_with($this->thumbnail, 'https://')) {
                return $this->thumbnail;
            }

            $normalized = ltrim($this->thumbnail, '/');
            if (str_starts_with($normalized, 'images/')) {
                return asset($normalized);
            }

            return Storage::disk('public')->url($this->thumbnail);
        }

        if ($this->sku) {
            $skuPath = 'images/products/'.strtolower($this->sku).'.jpg';
            if (is_file(public_path($skuPath))) {
                return asset($skuPath);
            }
        }

        return null;
    }

    /**
     * @return array<int, string>
     */
    public function galleryUrls(): array
    {
        $urls = [];

        if ($thumb = $this->thumbnailUrl()) {
            $urls[] = $thumb;
        }

        foreach ($this->gallery ?? [] as $img) {
            if (! is_string($img) || trim($img) === '') {
                continue;
            }

            if (str_starts_with($img, 'http://') || str_starts_with($img, 'https://')) {
                $urls[] = $img;
            } elseif (str_starts_with(ltrim($img, '/'), 'images/')) {
                $urls[] = asset(ltrim($img, '/'));
            } else {
                $urls[] = Storage::disk('public')->url($img);
            }
        }

        return array_values(array_unique($urls));
    }

    public function barcodeValue(): string
    {
        $custom = trim((string) $this->barcode);
        if ($custom !== '') {
            return $custom;
        }

        return BarcodeService::formatProductCode((int) $this->id);
    }
}
