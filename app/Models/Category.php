<?php

namespace App\Models;

use Database\Factories\CategoryFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

#[Fillable(['parent_id', 'name', 'slug', 'description', 'image', 'is_active', 'sort_order', 'meta_title', 'meta_description', 'meta_keywords'])]
class Category extends Model
{
    /** @use HasFactory<CategoryFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id')->orderBy('sort_order');
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function scopeRoots(Builder $query): Builder
    {
        return $query->whereNull('parent_id');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function imageUrl(): ?string
    {
        if ($this->image) {
            if (str_starts_with($this->image, 'http://') || str_starts_with($this->image, 'https://')) {
                return $this->image;
            }

            $normalized = ltrim($this->image, '/');
            if (str_starts_with($normalized, 'images/')) {
                return asset($normalized);
            }

            return Storage::disk('public')->url($this->image);
        }

        $defaults = [
            'laptops' => 'images/products/nt-ap-mba13m4.jpg',
            'smartphones' => 'images/products/nt-sm-s25u512.jpg',
            'monitors' => 'images/products/nt-sm-odg627.jpg',
            'audio' => 'images/products/nt-sn-xm5blk.jpg',
            'peripherals' => 'images/products/nt-lg-mxmech.jpg',
            'components' => 'images/products/nt-amd-9800x3d.jpg',
        ];

        $slug = strtolower((string) $this->slug);
        if (isset($defaults[$slug]) && is_file(public_path($defaults[$slug]))) {
            return asset($defaults[$slug]);
        }

        $firstProduct = $this->relationLoaded('products')
            ? $this->products->first()
            : $this->products()->active()->whereNotNull('thumbnail')->first();

        return $firstProduct?->thumbnailUrl();
    }
}
