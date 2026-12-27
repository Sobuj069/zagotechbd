<?php

namespace App\Models;

use App\Services\BarcodeService;
use Database\Factories\ProductFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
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
    'sizes',
    'variants',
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
            'sizes' => 'array',
            'variants' => 'array',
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

    public function homeSections(): BelongsToMany
    {
        return $this->belongsToMany(HomeSection::class, 'home_section_product')
            ->withPivot('sort_order')
            ->orderBy('home_sections.sort_order')
            ->orderBy('home_sections.id');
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

    public static function resolveMediaUrl(?string $path): ?string
    {
        if (! is_string($path) || trim($path) === '') {
            return null;
        }

        $trimmed = trim($path);
        if (str_starts_with($trimmed, 'http://') || str_starts_with($trimmed, 'https://')) {
            return $trimmed;
        }

        $normalized = ltrim($trimmed, '/');
        if (str_starts_with($normalized, 'images/')) {
            return asset($normalized);
        }

        return Storage::disk('public')->url($trimmed);
    }

    public function thumbnailUrl(): ?string
    {
        if ($url = self::resolveMediaUrl($this->thumbnail)) {
            return $url;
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
            if ($url = self::resolveMediaUrl(is_string($img) ? $img : null)) {
                $urls[] = $url;
            }
        }

        foreach ($this->colorOptions() as $color) {
            if ($color['image_url']) {
                $urls[] = $color['image_url'];
            }
        }

        foreach ($this->sizeOptions() as $size) {
            if ($size['image_url']) {
                $urls[] = $size['image_url'];
            }
        }

        foreach ($this->variantMediaList() as $variant) {
            if ($variant['image_url']) {
                $urls[] = $variant['image_url'];
            }
        }

        return array_values(array_unique($urls));
    }

    /**
     * @return array<int, array{name: string, hex: string, image_url: ?string}>
     */
    public function colorOptions(): array
    {
        $items = [];
        foreach (is_array($this->colors) ? $this->colors : [] as $color) {
            if (! is_array($color)) {
                continue;
            }
            $name = trim((string) ($color['name'] ?? ''));
            if ($name === '') {
                continue;
            }

            $items[] = [
                'name' => $name,
                'hex' => (string) ($color['hex'] ?? '#0f172a'),
                'image_url' => self::resolveMediaUrl(isset($color['image']) && is_string($color['image']) ? $color['image'] : null),
            ];
        }

        return $items;
    }

    /**
     * @return array<int, array{name: string, image_url: ?string}>
     */
    public function sizeOptions(): array
    {
        $items = [];
        foreach (is_array($this->sizes) ? $this->sizes : [] as $size) {
            if (! is_array($size)) {
                continue;
            }
            $name = trim((string) ($size['name'] ?? ''));
            if ($name === '') {
                continue;
            }

            $items[] = [
                'name' => $name,
                'image_url' => self::resolveMediaUrl(isset($size['image']) && is_string($size['image']) ? $size['image'] : null),
            ];
        }

        return $items;
    }

    /**
     * @return array<int, array{color: string, size: string, image_url: string}>
     */
    public function variantMediaList(): array
    {
        $items = [];
        foreach (is_array($this->variants) ? $this->variants : [] as $variant) {
            if (! is_array($variant)) {
                continue;
            }
            $imageUrl = self::resolveMediaUrl(isset($variant['image']) && is_string($variant['image']) ? $variant['image'] : null);
            if (! $imageUrl) {
                continue;
            }

            $color = trim((string) ($variant['color'] ?? ''));
            $size = trim((string) ($variant['size'] ?? ''));
            if ($color === '' && $size === '') {
                continue;
            }

            $items[] = [
                'color' => $color,
                'size' => $size,
                'image_url' => $imageUrl,
            ];
        }

        return $items;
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
