<?php

namespace App\Support;

use App\Models\Page;

class PageTemplates
{
    /**
     * @return array<string, array{label: string, sections: array<string, string>}>
     */
    public static function all(): array
    {
        return [
            'default' => [
                'label' => 'Default Page',
                'sections' => [
                    'hero' => 'Hero',
                    'body' => 'Full-width Body',
                    'quote' => 'Quote Banner',
                    'cta' => 'CTA',
                ],
            ],
            'home' => [
                'label' => 'Home',
                'sections' => [
                    'hero' => 'Hero',
                    'ticker' => 'Ticker',
                    'scroll_story' => 'Scroll Story',
                    'quote' => 'Quote Banner',
                    'stories_field' => 'Stories from the Field',
                    'identity_artifacts' => 'Objects of Desire',
                    'insta_gallery' => 'Instagram Gallery',
                    'newsletter' => 'Newsletter',
                    'scene_v' => 'Scene V / Social',
                ],
            ],
            'identity' => [
                'label' => 'Identity',
                'sections' => [
                    'hero' => 'Hero',
                    'ticker' => 'Ticker',
                    'glance' => 'At a Glance',
                    'story' => 'Story',
                    'pillars' => 'Creative Pillars',
                    'milestones' => 'The Thread',
                    'quote' => 'Quote Banner',
                    'faq' => 'FAQs',
                    'cta' => 'CTA',
                ],
            ],
            'journey' => [
                'label' => 'Journey',
                'sections' => [
                    'hero' => 'Hero',
                    'ticker' => 'Ticker',
                    'map' => 'How this page works',
                    'chapters' => 'Chapters',
                    'milestones' => 'Milestones',
                    'expect' => 'What you will find',
                    'quote' => 'Quote Banner',
                    'cta' => 'CTA',
                ],
            ],
            'carpediem' => [
                'label' => 'Carpe Diem',
                'sections' => [
                    'hero' => 'Hero Banner',
                    'animated_slider' => 'Animated Slider',
                    'parallax' => 'Parallax Image',
                    'scenes' => 'Scenes Heading',
                    'triple_slider' => 'Triple Slider',
                    'gallery' => 'Gallery / Mi Camino',
                ],
            ],
            'hello' => [
                'label' => 'Hello / Contact',
                'sections' => [
                    'hero' => 'Hero',
                    'form_copy' => 'Form Copy',
                    'location' => 'Location',
                ],
            ],
            'artifacts' => [
                'label' => 'Artifacts Listing',
                'sections' => [
                    'banner' => 'Banner',
                ],
            ],
            'jumps' => [
                'label' => 'Jumps Listing',
                'sections' => [
                    'hero' => 'Hero',
                ],
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function labels(): array
    {
        return collect(static::all())
            ->mapWithKeys(fn (array $t, string $key) => [$key => $t['label']])
            ->all();
    }

    /**
     * Default empty sections for a template (for new pages / seed bootstrap).
     *
     * @return list<array{type: string, label: string, sort_order: int, is_enabled: bool, content: array}>
     */
    public static function defaultSections(string $template): array
    {
        $def = static::all()[$template] ?? static::all()['home'];
        $out = [];
        $i = 0;
        foreach ($def['sections'] as $type => $label) {
            $out[] = [
                'type' => $type,
                'label' => $label,
                'sort_order' => $i++,
                'is_enabled' => true,
                'content' => SectionSchemas::defaultContent($type, $template),
            ];
        }

        return $out;
    }

    /**
     * Blade view for a CMS template key.
     */
    public static function viewFor(string $template): string
    {
        return match ($template) {
            'default' => 'screens.web.default.index',
            'home' => 'screens.web.home.index',
            'identity' => 'screens.web.about.index',
            'journey' => 'screens.web.journey.index',
            'carpediem' => 'screens.web.carpe-diem.index',
            'hello' => 'screens.web.contact.index',
            'artifacts' => 'screens.web.artifacts.index',
            'jumps' => 'screens.web.blogs.index',
            default => 'screens.web.default.index',
        };
    }

    /**
     * Slugs that conflict with fixed app routes / system pages.
     *
     * @return list<string>
     */
    public static function reservedSlugs(): array
    {
        return [
            'admin',
            'login',
            'register',
            'logout',
            'forgot-password',
            'reset-password',
            'verify-email',
            'confirm-password',
            'profile',
            'orders',
            'order-success',
            'cart',
            'checkout',
            'add-to-cart',
            'newsletter',
            'home',
            'identity',
            'journey',
            'carpediem',
            'hello',
            'artifacts',
            'jumps',
            'storage',
            'build',
            'up',
            'sanctum',
        ];
    }

    public static function isReservedSlug(string $slug): bool
    {
        return in_array(strtolower(trim($slug)), static::reservedSlugs(), true);
    }

    /**
     * Public URL path/URL for View links in admin.
     */
    public static function publicPath(Page $page): ?string
    {
        if ($page->is_system) {
            return match ($page->slug) {
                'home' => route('home'),
                'identity' => route('about'),
                'journey' => route('journey'),
                'carpediem' => route('carpediem'),
                'hello' => route('hello'),
                'artifacts' => route('artifacts.index'),
                'jumps' => route('blog.index'),
                default => url('/'.$page->slug),
            };
        }

        return route('cms.page', ['slug' => $page->slug]);
    }
}
