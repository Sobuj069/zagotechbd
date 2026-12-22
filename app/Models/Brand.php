<?php

namespace App\Models;

use Database\Factories\BrandFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

#[Fillable(['name', 'slug', 'logo', 'website', 'is_active'])]
class Brand extends Model
{
    /** @use HasFactory<BrandFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function logoUrl(): ?string
    {
        if ($this->logo) {
            if (str_starts_with($this->logo, 'http://') || str_starts_with($this->logo, 'https://')) {
                return $this->logo;
            }

            $normalized = ltrim($this->logo, '/');
            if (str_starts_with($normalized, 'images/')) {
                return asset($normalized);
            }

            return Storage::disk('public')->url($this->logo);
        }

        if ($this->slug) {
            foreach (['svg', 'png', 'jpg', 'webp'] as $ext) {
                $path = "images/brands/{$this->slug}.{$ext}";
                if (is_file(public_path($path))) {
                    return asset($path);
                }
            }
        }

        return null;
    }
}
