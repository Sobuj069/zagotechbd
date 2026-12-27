<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

#[Fillable([
    'title',
    'slug',
    'section',
    'content',
    'meta_title',
    'meta_description',
    'sort_order',
    'show_in_footer',
    'is_active',
])]
class SitePage extends Model
{
    public const string FOOTER_CACHE_KEY = 'site_pages.footer';

    protected $table = 'pages';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'show_in_footer' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (SitePage $page): void {
            if (! $page->slug) {
                $page->slug = Str::slug($page->title);
            }
        });

        static::saved(fn () => Cache::forget(self::FOOTER_CACHE_KEY));
        static::deleted(fn () => Cache::forget(self::FOOTER_CACHE_KEY));
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * @return array{company: array<int, array{title: string, slug: string}>, policies: array<int, array{title: string, slug: string}>}
     */
    public static function footerLinks(): array
    {
        try {
            return Cache::remember(self::FOOTER_CACHE_KEY, 3600, function (): array {
                $pages = static::query()
                    ->active()
                    ->where('show_in_footer', true)
                    ->orderBy('sort_order')
                    ->orderBy('title')
                    ->get(['title', 'slug', 'section']);

                return [
                    'company' => $pages->where('section', 'company')
                        ->map(fn (SitePage $p): array => ['title' => $p->title, 'slug' => $p->slug])
                        ->values()
                        ->all(),
                    'policies' => $pages->where('section', 'policies')
                        ->map(fn (SitePage $p): array => ['title' => $p->title, 'slug' => $p->slug])
                        ->values()
                        ->all(),
                ];
            });
        } catch (\Throwable) {
            return ['company' => [], 'policies' => []];
        }
    }
}
