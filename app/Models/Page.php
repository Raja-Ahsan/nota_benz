<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Page extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'template',
        'status',
        'seo_title',
        'seo_description',
        'seo_keywords',
        'canonical_url',
        'robots_index',
        'robots_follow',
        'og_title',
        'og_description',
        'og_image',
        'is_system',
        'sort_order',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'robots_index' => 'boolean',
            'robots_follow' => 'boolean',
            'is_system' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    public function sections(): HasMany
    {
        return $this->hasMany(PageSection::class)->orderBy('sort_order');
    }

    public function enabledSections(): HasMany
    {
        return $this->sections()->where('is_enabled', true);
    }

    public function isPublished(): bool
    {
        return $this->status === 'published';
    }

    public static function publishedBySlug(string $slug): ?self
    {
        return static::query()
            ->where('slug', $slug)
            ->where('status', 'published')
            ->with(['sections' => fn ($q) => $q->orderBy('sort_order')])
            ->first();
    }

    /**
     * Enabled sections keyed by type for Blade: $sections['hero']['heading'].
     *
     * @return array<string, array<string, mixed>>
     */
    public function sectionMap(): array
    {
        return $this->sections
            ->filter(fn (PageSection $section) => (bool) $section->is_enabled)
            ->mapWithKeys(fn (PageSection $section) => [
                $section->type => is_array($section->content) ? $section->content : [],
            ])
            ->toArray();
    }
}
