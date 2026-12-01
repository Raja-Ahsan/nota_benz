<?php

namespace Database\Seeders;

use App\Models\Page;
use App\Models\PageSection;
use App\Support\PageTemplates;
use Illuminate\Database\Seeder;

/**
 * Complete system CMS pages seeder (Home, Identity, Journey, Carpe Diem, Hello, Artifacts, Jumps).
 *
 * Live-safe by default:
 * - firstOrCreate each system page
 * - creates any missing section types with full seed content
 * - fills empty keys on existing sections (does not wipe admin edits)
 *
 * Fresh overwrite (empty/staging only):
 *   PAGE_SEED_FORCE=1 php artisan db:seed --class=PageContentSeeder
 */
class PageContentSeeder extends Seeder
{
    public function run(): void
    {
        $force = filter_var(env('PAGE_SEED_FORCE', false), FILTER_VALIDATE_BOOLEAN);

        foreach ($this->definitions() as $def) {
            $page = Page::firstOrCreate(
                ['slug' => $def['slug']],
                [
                    'title' => $def['title'],
                    'template' => $def['template'],
                    'status' => 'published',
                    'is_system' => true,
                    'seo_title' => $def['seo_title'] ?? $def['title'],
                    'seo_description' => $def['seo_description'] ?? null,
                    'sort_order' => $def['sort_order'] ?? 0,
                    'published_at' => now(),
                ]
            );

            // Keep system + template aligned without clobbering SEO/title edits.
            $page->forceFill([
                'is_system' => true,
                'template' => $def['template'],
                'sort_order' => $def['sort_order'] ?? $page->sort_order,
            ])->save();

            if ($page->status !== 'published' && ! $page->published_at) {
                $page->forceFill([
                    'status' => 'published',
                    'published_at' => now(),
                ])->save();
            }

            $defaults = collect(PageTemplates::defaultSections($page->template))->keyBy('type');
            $seedSections = $def['sections'] ?? [];

            // Every template section type — never miss a tab on live.
            foreach ($defaults as $type => $base) {
                $seedContent = is_array($seedSections[$type] ?? null) ? $seedSections[$type] : [];
                $fullContent = array_merge($base['content'] ?? [], $seedContent);

                $existing = PageSection::query()
                    ->where('page_id', $page->id)
                    ->where('type', $type)
                    ->first();

                if (! $existing) {
                    PageSection::create([
                        'page_id' => $page->id,
                        'type' => $type,
                        'label' => $base['label'],
                        'sort_order' => $base['sort_order'],
                        'is_enabled' => true,
                        'content' => $fullContent,
                    ]);

                    continue;
                }

                if ($force) {
                    $existing->update([
                        'label' => $base['label'],
                        'sort_order' => $base['sort_order'],
                        'is_enabled' => true,
                        'content' => $fullContent,
                    ]);

                    continue;
                }

                // Additive: only add keys the admin never saved (do not refill cleared fields).
                $merged = is_array($existing->content) ? $existing->content : [];
                foreach ($fullContent as $key => $value) {
                    if (! array_key_exists($key, $merged)) {
                        $merged[$key] = $value;
                    }
                }

                $existing->update([
                    'label' => $base['label'] ?: $existing->label,
                    'sort_order' => $base['sort_order'],
                    'content' => $merged,
                ]);
            }
        }
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function definitions(): array
    {
        return [
            [
                'slug' => 'home',
                'title' => 'Home',
                'template' => 'home',
                'sort_order' => 1,
                'seo_title' => 'NOTaBENZ — Home',
                'seo_description' => 'My Life. My Opus. Creative imprint of Mercedes A. Villamán.',
                'sections' => [
                    'hero' => [
                        'live_badge' => 'LIVE NOW',
                        'artist_name' => 'Mercedes A. Villamán',
                        'scene_label' => 'SCENE I',
                        'scene_rest' => '— Identity Moment',
                        'heading_line_1' => 'MY LIFE.',
                        'heading_line_2' => 'MY',
                        'heading_accent' => 'OPUS.',
                        'sub_line_1' => 'NOTaBENZ - A PERSPECTIVE.',
                        'sub_line_2' => 'Not Because, But inSpite of',
                        'cta_primary_label' => 'Down the Rabbit Hole',
                        'cta_primary_url' => '/journey',
                        'cta_secondary_label' => 'Discover Artifacts',
                        'cta_secondary_url' => '/artifacts',
                        'background_video' => 'assets/video/hero-section-bg-video.mp4',
                    ],
                    'ticker' => [
                        'words' => array_map(fn ($w) => ['word' => $w], [
                            'Tail Hiker', 'Traveler', 'Artist', 'Pilgrim', 'Storyteller', 'Explorer',
                            'Tail Hiker', 'Writer', 'Traveler', 'Artist', 'Pilgrim', 'Storyteller', 'Sun Dancer', 'Tail Hiker',
                        ]),
                    ],
                    'scroll_story' => [
                        'slides' => [
                            [
                                'kicker_line' => '— Take I',
                                'kicker_title' => ' — The Origin',
                                'line1' => 'Born from a ',
                                'em' => 'single Mother',
                                'em_accent' => '',
                                'line2' => ' — on a Carnival Day',
                                'body_1' => 'A Dominican born Dominiquena turned Dominirrican by the New York City Winters.',
                                'body_2' => 'Mercedes A. Villaman tried not to be a Writer but could not. In spite of that, she tried to be a writer. And she always was. Mercedes tried to be an artist, hopscotching her way thru and through, she took notes, pictures, sounds and memories.',
                                'progress' => 'SCENE II — Take I of IV',
                                'image' => 'assets/images/client-image.png',
                            ],
                            [
                                'kicker_line' => '— Take II',
                                'kicker_title' => ' — The Road',
                                'line1' => ' Where in the world',
                                'em' => ' is Mercedes ',
                                'em_accent' => 'NOTaBENZ',
                                'line2' => '.',
                                'body_1' => 'The Camino de Santiago. The streets of Havana. Shikoku 88 Temples. Hopscotching through the world, Mercedes is always her own map.',
                                'body_2' => 'Traveling is a journey toward Herself, A jump into the Mush Pit. Her odyssey toward the Multitude.',
                                'progress' => 'SCENE II — Take II of IV',
                                'image' => 'assets/images/new-slider-img-04.jpg',
                            ],
                            [
                                'kicker_line' => '— Take III',
                                'kicker_title' => ' — The Art',
                                'line1' => "Graffiti.\nUrban Art. ",
                                'em' => 'The Sound of Silence.',
                                'em_accent' => '',
                                'line2' => '',
                                'body_1' => 'Indifferent to galleries, some art lives on walls, in margins, in the gap between what is said and what is not. With eyes wide open NOTaBENZ listens.',
                                'body_2' => '"I tell you, if these were silent, the very stones would cry out." (Luke 19:37-40)',
                                'progress' => 'SCENE II — Take III of IV',
                                'image' => 'assets/images/new-slider-img-03.jpg',
                            ],
                            [
                                'kicker_line' => '— Take IV',
                                'kicker_title' => ' — The Philosophy',
                                'line1' => 'Identity is not',
                                'em' => ' given',
                                'em_accent' => '',
                                'line2' => ". It is built —\nword by deliberate word.",
                                'body_1' => "What's in a name? NOTaBENZ is a refusal. A manifest. A signal. A code undefined by brands, labels or DNA",
                                'body_2' => 'This is the world we are building, one story at a time. You are either in it, or you are still deciding. Both are fine. The door is always open.',
                                'progress' => 'SCENE IV — Take IV of IV',
                                'image' => 'assets/images/slider-img-04.png',
                            ],
                        ],
                    ],
                    'quote' => [
                        'text' => '"Yo misma fui mi ruta. I was my own route."',
                        'attribution' => '— Julia de Burgos',
                        'background_image' => 'assets/images/khan.jpg',
                    ],
                    'stories_field' => [
                        'scene_label' => 'SCENE III',
                        'scene_rest' => '— The Writing',
                        'title_line_1' => 'Stories from',
                        'title_line_2' => ' the Field',
                        'all_link_label' => 'All stories',
                        'all_link_url' => '/jumps',
                        'cards' => [
                            ['image' => 'assets/images/stories-img-01.png', 'category' => 'Manifesto', 'title' => 'Don’t Let the Bastards Grind You Down', 'meta' => 'Dec 30, 2025 · 2 min', 'url' => '/jumps', 'featured' => true],
                            ['image' => 'assets/images/stories-img-02.png', 'category' => 'Personal', 'title' => 'Letters I Never Sent', 'meta' => 'Dec 30, 2025 · 1 min', 'url' => '/jumps', 'featured' => false],
                            ['image' => 'assets/images/stories-img-03.png', 'category' => 'Travel', 'title' => 'The Camino: Walking Into Myself', 'meta' => 'Nov 12, 2025 · 5 min', 'url' => '/jumps', 'featured' => false],
                        ],
                    ],
                    'identity_artifacts' => [
                        'scene_label' => 'SCENE IV',
                        'scene_rest' => '— Identity Artifacts',
                        'title_line_1' => 'OBJECTS OF',
                        'title_line_2' => ' DESIRE',
                        'sub' => 'Look and Shop - Get or Give',
                        'browse_label' => 'Browse all',
                    ],
                    'insta_gallery' => [
                        'handle_label' => '@villamanmercedes',
                        'handle_url' => 'https://www.instagram.com/villamanmercedes/',
                        'top_images' => array_map(fn ($src) => ['src' => $src], [
                            'assets/images/slider-img-01.png',
                            'assets/images/slider-img-02.png',
                            'assets/images/slider-images/01.png',
                            'assets/images/slider-images/02.png',
                            'assets/images/slider-images/03.png',
                            'assets/images/slider-images/04.png',
                            'assets/images/slider-images/05.png',
                            'assets/images/slider-images/06.png',
                            'assets/images/stories-img-01.png',
                            'assets/images/image-02.png',
                            'assets/images/image-03.png',
                            'assets/images/image-04.png',
                        ]),
                        'bottom_images' => array_map(fn ($src) => ['src' => $src], [
                            'assets/images/slider-images/07.png',
                            'assets/images/slider-images/08.png',
                            'assets/images/slider-images/09.png',
                            'assets/images/slider-images/10.png',
                            'assets/images/slider-images/11.png',
                            'assets/images/slider-img-03.png',
                            'assets/images/slider-img-04.png',
                            'assets/images/stories-img-02.png',
                            'assets/images/stories-img-03.png',
                            'assets/images/pen.png',
                            'assets/images/image-05.png',
                            'assets/images/image-06.png',
                            'assets/images/image-07.png',
                            'assets/images/image-08.png',
                        ]),
                    ],
                    'newsletter' => [
                        'kicker' => 'Stay close',
                        'heading' => 'Join the Inner Circle',
                        'sub' => 'Notes from the road, new jumps, and studio signals — occasional, never noisy.',
                        'button_label' => 'Subscribe',
                        'placeholder' => 'Email address',
                        'background_image' => 'assets/images/new-letter-bg.png',
                    ],
                    'scene_v' => [
                        'scene_label' => 'Scene V',
                        'scene_rest' => '— The Connection',
                        'heading' => 'Find NOTaBENZ',
                        'heading_accent' => 'You just entered a world.',
                        'sub' => 'Follow the work across platforms.',
                        'cta_primary_label' => 'Enter the full world',
                        'cta_primary_url' => '/journey',
                        'cta_secondary_label' => 'Send a message',
                        'cta_secondary_url' => '/hello',
                        'background_image' => 'assets/images/scene-v-bg-image.png',
                        'divider_image' => 'assets/images/center-line.png',
                        'socials' => [
                            ['label' => 'Facebook', 'url' => '#', 'icon' => 'assets/images/social-icon-01.png'],
                            ['label' => 'Instagram', 'url' => 'https://www.instagram.com/villamanmercedes/', 'icon' => 'assets/images/social-icon-02.png'],
                            ['label' => 'TikTok', 'url' => '#', 'icon' => 'assets/images/social-icon-03.png'],
                            ['label' => 'YouTube', 'url' => '#', 'icon' => 'assets/images/social-icon-04.png'],
                            ['label' => 'X', 'url' => '#', 'icon' => 'assets/images/social-icon-05.png'],
                        ],
                    ],
                ],
            ],
            [
                'slug' => 'identity',
                'title' => 'Identity',
                'template' => 'identity',
                'sort_order' => 2,
                'seo_title' => 'Identity — NOTaBENZ',
                'sections' => [
                    'hero' => [
                        'scene_label' => 'NOTaBENZ',
                        'scene_rest' => 'Studio & story',
                        'heading_line_1' => 'Where words',
                        'heading_line_2' => 'meet',
                        'heading_accent' => 'wonder',
                        'paragraph' => 'The creative imprint of Mercedes A. Villamán — writing, travel, and visual work in one continuous voice.',
                        'sub_line_1' => 'Purpose-led narrative · Field-tested craft · Editorial calm',
                        'cta_primary_label' => 'Read our story',
                        'cta_primary_url' => '#about-story',
                        'cta_secondary_label' => 'Work with us',
                        'cta_secondary_url' => 'mailto:info@notabenz.com',
                        'background_image' => 'assets/images/slider-img-02.png',
                    ],
                    'ticker' => [
                        'words' => array_map(fn ($w) => ['word' => $w], [
                            'Authenticity', 'Curiosity', 'Craft', 'Motion', 'Memory', 'Borderlands', 'Voice', 'Stillness',
                            'Authenticity', 'Curiosity', 'Craft', 'Motion', 'Memory', 'Borderlands', 'Voice', 'Stillness',
                        ]),
                    ],
                    'glance' => [
                        'heading' => 'At a glance',
                        'intro' => 'A single perspective across language, journey, and image — built for readers who stay.',
                        'cards' => [
                            ['number' => '01', 'title' => 'Discipline', 'body' => 'Long-form writing and editorial essays grounded in lived experience.'],
                            ['number' => '02', 'title' => 'Motion', 'body' => 'Travel as research — roads walked as sentences earned.'],
                            ['number' => '03', 'title' => 'Image', 'body' => 'Visual artifacts that hold a moment still.'],
                        ],
                    ],
                    'story' => [
                        'kicker' => 'Our story',
                        'heading' => 'Dominican roots.',
                        'heading_accent' => 'A world-wandering creative practice.',
                        'body' => '<p>NOTaBENZ is not a billboard — it is a record.</p>',
                        'image' => 'assets/images/client-gif.gif',
                        'founder_label' => 'Founder',
                        'founder_name' => 'Mercedes A. Villamán',
                        'founder_role' => 'Writer · Traveler · Artist',
                        'cta_primary_label' => 'See the scroll story',
                        'cta_primary_url' => '/#scroll-story',
                        'cta_secondary_label' => 'Interview & press',
                        'cta_secondary_url' => 'mailto:info@notabenz.com',
                    ],
                    'pillars' => [
                        'kicker' => 'How the work shows up',
                        'heading' => 'Three doors into the same house',
                        'intro' => 'Each pillar feeds the others — none are silos. Pick an entry; the voice stays consistent.',
                        'items' => [
                            [
                                'image' => 'assets/images/stories-img-02.png',
                                'label' => 'Pillar I',
                                'title' => 'Writing & essays',
                                'body' => 'Long-form narrative, letters, and editorial pieces that favour texture, research, and moral clarity.',
                            ],
                            [
                                'image' => 'assets/images/slider-img-03.png',
                                'label' => 'Pillar II',
                                'title' => 'Travel dispatches',
                                'body' => 'Field notes from borders, cities, and quiet towns — always with consent, context, and cultural humility.',
                            ],
                            [
                                'image' => 'assets/images/stories-img-03.png',
                                'label' => 'Pillar III',
                                'title' => 'Visual & mixed media',
                                'body' => 'Photography, collage, and tactile studies that let colour and line speak when silence is stronger than syntax.',
                            ],
                        ],
                    ],
                    'milestones' => [
                        'kicker' => 'The thread',
                        'heading' => 'Milestones along the path',
                        'intro' => 'Not a résumé — a spine. Each chapter taught a different skill in listening.',
                        'items' => [
                            [
                                'title' => 'Roots & language',
                                'body' => 'Growing up with Dominican cadence, books smuggled in backpacks, and the sense that stories could be shelter.',
                            ],
                            [
                                'title' => 'Crossings',
                                'body' => 'Travel reframed as fieldwork — collecting detail, doubt, and gratitude in equal measure.',
                            ],
                            [
                                'title' => 'NOTaBENZ takes shape',
                                'body' => 'The imprint becomes a home for one voice across essays, letters, and visual studies.',
                            ],
                            [
                                'title' => 'Today',
                                'body' => 'Ongoing projects, guest collaborations, and readers who return for the slow burn rather than the hot take.',
                            ],
                        ],
                    ],
                    'quote' => [
                        'text' => 'Identity is not given. It is built — word by deliberate word.',
                        'attribution' => '— Mercedes A. Villamán',
                        'background_image' => 'assets/images/khan.jpg',
                    ],
                    'faq' => [
                        'kicker' => 'Questions',
                        'heading' => 'Before you dive in',
                        'items' => [
                            [
                                'question' => 'What is NOTaBENZ?',
                                'answer' => 'A creative imprint led by Mercedes A. Villamán — a meeting point for literary work, travel narrative, and visual exploration.',
                            ],
                            [
                                'question' => 'Is this a brand or a person?',
                                'answer' => 'Both, intentionally. The name holds the work; the work is inseparable from the life behind it.',
                            ],
                            [
                                'question' => 'Do you take commissions or collaborations?',
                                'answer' => 'Select editorial, travel, and visual partnerships are welcome. Reach out with context, timeline, and what success looks like for you.',
                            ],
                            [
                                'question' => 'Where should a new reader start?',
                                'answer' => 'Begin with the scroll story on the home page, then follow the medium that pulls you — prose, field notes, or image.',
                            ],
                        ],
                    ],
                    'cta' => [
                        'heading' => 'Walk with us',
                        'paragraph' => 'Explore the journey, the jumps, or say hello.',
                        'cta_primary_label' => 'Journey',
                        'cta_primary_url' => '/journey',
                        'cta_secondary_label' => 'Hello',
                        'cta_secondary_url' => '/hello',
                    ],
                ],
            ],
            [
                'slug' => 'journey',
                'title' => 'Journey',
                'template' => 'journey',
                'sort_order' => 3,
                'seo_title' => 'Journey — NOTaBENZ',
                'sections' => [
                    'hero' => [
                        'scene_label' => 'SCENE II',
                        'scene_rest' => '— The path',
                        'heading_line_1' => 'THE',
                        'heading_line_2' => 'LONG',
                        'heading_accent' => 'arc',
                        'paragraph' => 'A guided map of how NOTaBENZ moves — from origin to philosophy — and how you can walk beside it.',
                        'sub_line_1' => 'Chapters · Field notes · Living archive',
                        'cta_primary_label' => 'Explore chapters',
                        'cta_primary_url' => '#',
                        'cta_secondary_label' => 'Full scroll story',
                        'cta_secondary_url' => '/#scroll-story',
                        'background_image' => 'assets/images/slider-img-04.png',
                    ],
                    'ticker' => [
                        'words' => array_map(fn ($w) => ['word' => $w], [
                            'Origin', 'Road', 'Art', 'Philosophy', 'Notebook', 'Border', 'Return', 'Light',
                            'Origin', 'Road', 'Art', 'Philosophy', 'Notebook', 'Border', 'Return', 'Light',
                        ]),
                    ],
                    'map' => [
                        'kicker' => 'How this page works',
                        'heading' => 'The home page tells the story in motion. Here, the same arc is',
                        'heading_accent' => 'indexed and legible',
                        'heading_suffix' => '— built for return visits and deep dives.',
                        'cards' => [
                            ['number' => '01', 'title' => 'Orient', 'body' => 'Start with origin and intent — who speaks, why it matters, and what “NOTaBENZ” refuses.'],
                            ['number' => '02', 'title' => 'Traverse', 'body' => 'Follow the road and the studio — miles, margins, murals, and the discipline of showing up.'],
                            ['number' => '03', 'title' => 'Anchor', 'body' => 'Land on philosophy and next steps — identity as practice, and where to read or collaborate next.'],
                        ],
                    ],
                    'chapters' => [
                        'kicker' => 'Chapters',
                        'heading' => 'Four beats. One spine.',
                        'intro' => 'Follow the arc from origin to philosophy.',
                        'item_link_label' => 'Experience in scroll',
                        'item_link_url' => '/#scroll-story',
                        'side_image' => 'assets/images/nota-a-benz-profile-01.jpg',
                        'side_caption' => '“Every road walked is a sentence written.” — carry that line with you through the scroll story.',
                        'items' => [
                            ['number' => 'I', 'title' => 'The Origin', 'summary' => 'Dominican roots, a refusal of the ordinary, and a voice sharpened between continents.', 'image' => 'assets/images/slider-img-01.png'],
                            ['number' => 'II', 'title' => 'The Road', 'summary' => 'Travel as research — evidence from the Camino, Havana, Lisbon, and every line walked on purpose.', 'image' => 'assets/images/slider-img-02.png'],
                            ['number' => 'III', 'title' => 'The Art', 'summary' => 'Street and conceptual work — language as canvas, meaning in the gap between said and meant.', 'image' => 'assets/images/slider-img-03.png'],
                            ['number' => 'IV', 'title' => 'The Philosophy', 'summary' => 'Identity built word by word — an open door to the world NOTaBENZ is building with readers.', 'image' => 'assets/images/slider-img-04.png'],
                        ],
                    ],
                    'milestones' => [
                        'kicker' => 'Milestones',
                        'heading' => 'Rhythm of the work',
                        'intro' => 'Not a calendar of hype — a sequence of commitments that keep the journey honest.',
                        'items' => [
                            ['title' => 'Archive & essays', 'body' => 'Long-form pieces and letters published on a slow cadence — quality before volume.'],
                            ['title' => 'Field seasons', 'body' => 'Travel windows where notebooks fill first; stories follow after reflection.'],
                            ['title' => 'Studio releases', 'body' => 'Visual studies, prints, and artifacts when the work demands a physical echo.'],
                            ['title' => 'Community', 'body' => 'Readers, collaborators, and fellow walkers — invitations open via the studio inbox.'],
                        ],
                    ],
                    'expect' => [
                        'kicker' => 'What you will find',
                        'heading' => 'Along the route',
                        'image' => 'assets/images/nota-a-benz-profile-01.jpg',
                        'caption' => '“Every road walked is a sentence written.” — carry that line with you through the scroll story.',
                        'bullets' => [
                            ['text' => 'Editorial narrative with cinematic pacing — not listicles.'],
                            ['text' => 'Travel ethics: consent, context, and humility in every dispatch.'],
                            ['text' => 'Visual and written work shown as one ecosystem, not separate “channels”.'],
                            ['text' => 'Clear calls to read deeper, explore artifacts, or write the studio.'],
                        ],
                        'cta_primary_label' => 'Meet the studio',
                        'cta_primary_url' => '/identity',
                        'cta_secondary_label' => 'Pitch a collaboration',
                        'cta_secondary_url' => 'mailto:info@notabenz.com',
                    ],
                    'quote' => [
                        'text' => 'Travel was never tourism. It was research. Evidence-gathering. A study in how different people hold the same desire to be fully alive.',
                        'attribution' => '— NOTaBENZ',
                        'background_image' => 'assets/images/khan.jpg',
                    ],
                    'cta' => [
                        'heading' => 'Continue the path',
                        'paragraph' => 'Return home for the scroll story, or browse artifacts.',
                        'cta_primary_label' => 'Home story',
                        'cta_primary_url' => '/#scroll-story',
                        'cta_secondary_label' => 'Artifacts',
                        'cta_secondary_url' => '/artifacts',
                    ],
                ],
            ],
            [
                'slug' => 'carpediem',
                'title' => 'Carpe Diem',
                'template' => 'carpediem',
                'sort_order' => 4,
                'seo_title' => 'Carpe Diem — NOTaBENZ',
                'sections' => [
                    'hero' => [
                        'heading_line_1' => 'Carpe Diem',
                        'paragraph' => 'The desire to Seize a Moment. The moment. Pictures, Portraits, Images to grasp a glance, to hold an instant, grabbing a moment to catch and make Time stand still.',
                        'background_video' => 'assets/images/video-01.mp4',
                        'background_image' => 'assets/images/video-01-frame.avif',
                    ],
                    'animated_slider' => [
                        'images' => array_map(
                            fn ($n) => ['src' => 'assets/images/carpedeim/animated-slider/'.str_pad((string) $n, 2, '0', STR_PAD_LEFT).'.jpg'],
                            range(1, 12)
                        ),
                    ],
                    'parallax' => [
                        'image' => 'assets/images/carpedeim/banner-01.avif',
                    ],
                    'scenes' => [
                        'heading' => 'SCENES AND COMPOSITIONS',
                        'background_image' => 'assets/images/carpedeim/banner-02.avif',
                    ],
                    'triple_slider' => [
                        'images' => array_map(
                            fn ($n) => ['src' => 'assets/images/carpedeim/slider/'.str_pad((string) $n, 2, '0', STR_PAD_LEFT).'.avif'],
                            range(1, 4)
                        ),
                    ],
                    'gallery' => [
                        'heading' => 'MI CAMINO',
                        'background_image' => 'assets/images/carpedeim/banner-03.avif',
                        'images' => array_map(
                            fn ($n) => ['src' => 'assets/images/carpedeim/gallery/'.str_pad((string) $n, 2, '0', STR_PAD_LEFT).'.avif'],
                            range(1, 4)
                        ),
                    ],
                ],
            ],
            [
                'slug' => 'hello',
                'title' => 'Hello',
                'template' => 'hello',
                'sort_order' => 5,
                'seo_title' => 'Hello — NOTaBENZ',
                'sections' => [
                    'hero' => [
                        'scene_label' => 'NOTaBENZ',
                        'scene_rest' => 'Say hello',
                        'heading_line_1' => 'Hello',
                        'paragraph' => 'Questions, collaborations, or a quiet note — write from the form below. Charlottesville is home base.',
                        'background_image' => 'assets/images/slider-img-02.png',
                    ],
                    'form_copy' => [
                        'heading' => 'Get in touch',
                        'intro' => '',
                    ],
                    'location' => [
                        'label' => 'Location',
                        'address' => 'Charlottesville, VA 22902 USA',
                        'email' => 'info@notabenz.com',
                        'map_embed_query' => 'Charlottesville, VA 22902 USA',
                    ],
                ],
            ],
            [
                'slug' => 'artifacts',
                'title' => 'Artifacts',
                'template' => 'artifacts',
                'sort_order' => 6,
                'seo_title' => 'Artifacts — NOTaBENZ',
                'sections' => [
                    'banner' => [
                        'heading' => 'Artifacts',
                        'background_image' => 'assets/images/image-08.png',
                    ],
                ],
            ],
            [
                'slug' => 'jumps',
                'title' => 'Jumps',
                'template' => 'jumps',
                'sort_order' => 7,
                'seo_title' => 'Jumps — NOTaBENZ',
                'seo_description' => 'Essays, letters, and field notes from NOTaBENZ.',
                'sections' => [
                    'hero' => [
                        'heading_line_1' => 'Jumps',
                        'paragraph' => 'Essays, letters, and notes from the road.',
                        'background_image' => 'assets/images/slider-img-03.png',
                    ],
                ],
            ],
        ];
    }
}
