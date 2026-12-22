<?php

namespace App\Models;

use Database\Factories\BannerFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

#[Fillable([
    'placement',
    'badge',
    'badge_color',
    'title',
    'cta_label',
    'cta_url',
    'image',
    'sort_order',
    'is_active',
])]
class Banner extends Model
{
    /** @use HasFactory<BannerFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function badgeClasses(): string
    {
        return match ($this->badge_color) {
            'gold' => 'bg-[#FFD700] text-black',
            'red' => 'bg-[#DC3545] text-white',
            default => 'bg-[#72BF44] text-black',
        };
    }

    public function imageUrl(): ?string
    {
        if (! $this->image) {
            return null;
        }

        if (str_starts_with($this->image, 'http://') || str_starts_with($this->image, 'https://')) {
            return $this->image;
        }

        $normalized = ltrim($this->image, '/');
        if (str_starts_with($normalized, 'images/')) {
            return asset($normalized);
        }

        return Storage::disk('public')->url($this->image);
    }
}
