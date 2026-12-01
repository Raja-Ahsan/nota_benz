<?php

namespace App\Support;

use App\Models\Page;

class CmsPage
{
    /**
     * @return array{page: ?Page, sections: array<string, array<string, mixed>>}
     */
    public static function load(string $slug): array
    {
        $page = Page::publishedBySlug($slug);

        return [
            'page' => $page,
            'sections' => $page ? $page->sectionMap() : [],
        ];
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    public static function sections(string $slug): array
    {
        return static::load($slug)['sections'];
    }
}
