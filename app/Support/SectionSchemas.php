<?php

namespace App\Support;

class SectionSchemas
{
    /**
     * Field schemas keyed by section type.
     *
     * @return array<string, array{fields: list<array<string, mixed>>}>
     */
    public static function all(): array
    {
        return [
            'hero' => [
                'fields' => [
                    // Home-only hero chrome
                    ['key' => 'live_badge', 'label' => 'Live badge text', 'type' => 'text', 'templates' => ['home']],
                    ['key' => 'artist_name', 'label' => 'Artist name', 'type' => 'text', 'templates' => ['home']],
                    ['key' => 'scene_label', 'label' => 'Scene label (left)', 'type' => 'text'],
                    ['key' => 'scene_rest', 'label' => 'Scene rest (right)', 'type' => 'text'],
                    ['key' => 'heading_line_1', 'label' => 'Heading line 1', 'type' => 'text'],
                    ['key' => 'heading_line_2', 'label' => 'Heading line 2', 'type' => 'text'],
                    ['key' => 'heading_accent', 'label' => 'Heading accent', 'type' => 'text'],
                    ['key' => 'sub_line_1', 'label' => 'Sub line 1', 'type' => 'text'],
                    ['key' => 'sub_line_2', 'label' => 'Sub line 2', 'type' => 'text'],
                    ['key' => 'cta_primary_label', 'label' => 'Primary CTA label', 'type' => 'text', 'default' => 'Down the Rabbit Hole'],
                    ['key' => 'cta_primary_url', 'label' => 'Primary CTA URL', 'type' => 'url', 'default' => '/journey'],
                    ['key' => 'cta_secondary_label', 'label' => 'Secondary CTA label', 'type' => 'text', 'default' => 'Discover Artifacts'],
                    ['key' => 'cta_secondary_url', 'label' => 'Secondary CTA URL', 'type' => 'url', 'default' => '/artifacts'],
                    ['key' => 'background_image', 'label' => 'Background image', 'type' => 'image'],
                    // Video hero only on Home + Carpe Diem
                    [
                        'key' => 'background_video',
                        'label' => 'Background video',
                        'type' => 'video',
                        'templates' => ['home', 'carpediem'],
                        'default_by_template' => [
                            'home' => 'assets/video/hero-section-bg-video.mp4',
                            'carpediem' => 'assets/images/video-01.mp4',
                        ],
                    ],
                    ['key' => 'paragraph', 'label' => 'Paragraph', 'type' => 'html'],
                ],
            ],
            'ticker' => [
                'fields' => [
                    [
                        'key' => 'words',
                        'label' => 'Ticker words',
                        'type' => 'repeatable',
                        'item_fields' => [
                            ['key' => 'word', 'label' => 'Word', 'type' => 'text'],
                        ],
                        'default' => array_map(fn ($w) => ['word' => $w], [
                            'Origin', 'Road', 'Art', 'Philosophy', 'Notebook', 'Border', 'Return', 'Light',
                            'Origin', 'Road', 'Art', 'Philosophy', 'Notebook', 'Border', 'Return', 'Light',
                        ]),
                    ],
                ],
            ],
            'map' => [
                'fields' => [
                    ['key' => 'kicker', 'label' => 'Kicker', 'type' => 'text', 'default' => 'How this page works'],
                    ['key' => 'heading', 'label' => 'Heading', 'type' => 'text', 'default' => 'The home page tells the story in motion. Here, the same arc is'],
                    ['key' => 'heading_accent', 'label' => 'Heading accent', 'type' => 'text', 'default' => 'indexed and legible'],
                    ['key' => 'heading_suffix', 'label' => 'Heading suffix', 'type' => 'text', 'default' => '— built for return visits and deep dives.'],
                    [
                        'key' => 'cards',
                        'label' => 'Map cards',
                        'type' => 'repeatable',
                        'item_fields' => [
                            ['key' => 'number', 'label' => 'Number', 'type' => 'text'],
                            ['key' => 'title', 'label' => 'Title', 'type' => 'text'],
                            ['key' => 'body', 'label' => 'Body', 'type' => 'textarea'],
                        ],
                        'default' => [
                            ['number' => '01', 'title' => 'Orient', 'body' => 'Start with origin and intent — who speaks, why it matters, and what “NOTaBENZ” refuses.'],
                            ['number' => '02', 'title' => 'Traverse', 'body' => 'Follow the road and the studio — miles, margins, murals, and the discipline of showing up.'],
                            ['number' => '03', 'title' => 'Anchor', 'body' => 'Land on philosophy and next steps — identity as practice, and where to read or collaborate next.'],
                        ],
                    ],
                ],
            ],
            'milestones' => [
                'fields' => [
                    ['key' => 'kicker', 'label' => 'Kicker', 'type' => 'text', 'default' => 'Milestones'],
                    ['key' => 'heading', 'label' => 'Heading', 'type' => 'text', 'default' => 'Rhythm of the work'],
                    ['key' => 'intro', 'label' => 'Intro', 'type' => 'textarea', 'default' => 'Not a calendar of hype — a sequence of commitments that keep the journey honest.'],
                    [
                        'key' => 'items',
                        'label' => 'Milestone items',
                        'type' => 'repeatable',
                        'item_fields' => [
                            ['key' => 'title', 'label' => 'Title', 'type' => 'text'],
                            ['key' => 'body', 'label' => 'Body', 'type' => 'textarea'],
                        ],
                        'default' => [
                            ['title' => 'Archive & essays', 'body' => 'Long-form pieces and letters published on a slow cadence — quality before volume.'],
                            ['title' => 'Field seasons', 'body' => 'Travel windows where notebooks fill first; stories follow after reflection.'],
                            ['title' => 'Studio releases', 'body' => 'Visual studies, prints, and artifacts when the work demands a physical echo.'],
                            ['title' => 'Community', 'body' => 'Readers, collaborators, and fellow walkers — invitations open via the studio inbox.'],
                        ],
                    ],
                ],
            ],
            'expect' => [
                'fields' => [
                    ['key' => 'kicker', 'label' => 'Kicker', 'type' => 'text', 'default' => 'What you will find'],
                    ['key' => 'heading', 'label' => 'Heading', 'type' => 'text', 'default' => 'Along the route'],
                    ['key' => 'image', 'label' => 'Side image', 'type' => 'image', 'default' => 'assets/images/nota-a-benz-profile-01.jpg'],
                    ['key' => 'caption', 'label' => 'Image caption', 'type' => 'textarea', 'default' => '“Every road walked is a sentence written.” — carry that line with you through the scroll story.'],
                    [
                        'key' => 'bullets',
                        'label' => 'Bullet points',
                        'type' => 'repeatable',
                        'item_fields' => [
                            ['key' => 'text', 'label' => 'Text', 'type' => 'text'],
                        ],
                        'default' => [
                            ['text' => 'Editorial narrative with cinematic pacing — not listicles.'],
                            ['text' => 'Travel ethics: consent, context, and humility in every dispatch.'],
                            ['text' => 'Visual and written work shown as one ecosystem, not separate “channels”.'],
                            ['text' => 'Clear calls to read deeper, explore artifacts, or write the studio.'],
                        ],
                    ],
                    ['key' => 'cta_primary_label', 'label' => 'Primary CTA label', 'type' => 'text', 'default' => 'Meet the studio'],
                    ['key' => 'cta_primary_url', 'label' => 'Primary CTA URL', 'type' => 'url', 'default' => '/identity'],
                    ['key' => 'cta_secondary_label', 'label' => 'Secondary CTA label', 'type' => 'text', 'default' => 'Pitch a collaboration'],
                    ['key' => 'cta_secondary_url', 'label' => 'Secondary CTA URL', 'type' => 'url', 'default' => 'mailto:info@notabenz.com'],
                ],
            ],
            'scroll_story' => [
                'fields' => [
                    [
                        'key' => 'slides',
                        'label' => 'Slides',
                        'type' => 'repeatable',
                        'item_fields' => [
                            ['key' => 'kicker_line', 'label' => 'Kicker line', 'type' => 'text'],
                            ['key' => 'kicker_title', 'label' => 'Kicker title', 'type' => 'text'],
                            ['key' => 'line1', 'label' => 'Line 1', 'type' => 'textarea'],
                            ['key' => 'em', 'label' => 'Emphasized text', 'type' => 'text'],
                            ['key' => 'em_accent', 'label' => 'Em accent (typewriter)', 'type' => 'text'],
                            ['key' => 'line2', 'label' => 'Line 2', 'type' => 'textarea'],
                            ['key' => 'body_1', 'label' => 'Body paragraph 1', 'type' => 'textarea'],
                            ['key' => 'body_2', 'label' => 'Body paragraph 2', 'type' => 'textarea'],
                            ['key' => 'progress', 'label' => 'Progress label', 'type' => 'text'],
                            ['key' => 'image', 'label' => 'Background image', 'type' => 'image'],
                        ],
                    ],
                ],
            ],
            'quote' => [
                'fields' => [
                    [
                        'key' => 'text',
                        'label' => 'Quote text',
                        'type' => 'html',
                        'default' => 'Travel was never tourism. It was research. Evidence-gathering. A study in how different people hold the same desire to be fully alive.',
                    ],
                    [
                        'key' => 'attribution',
                        'label' => 'Attribution',
                        'type' => 'text',
                        'default' => '— NOTaBENZ',
                    ],
                    ['key' => 'background_image', 'label' => 'Background image', 'type' => 'image', 'default' => 'assets/images/khan.jpg'],
                ],
            ],
            'stories_field' => [
                'fields' => [
                    ['key' => 'scene_label', 'label' => 'Scene label', 'type' => 'text'],
                    ['key' => 'scene_rest', 'label' => 'Scene rest', 'type' => 'text'],
                    ['key' => 'title_line_1', 'label' => 'Title line 1', 'type' => 'text'],
                    ['key' => 'title_line_2', 'label' => 'Title accent line', 'type' => 'text'],
                    ['key' => 'all_link_label', 'label' => 'All stories link label', 'type' => 'text', 'default' => 'All stories'],
                    ['key' => 'all_link_url', 'label' => 'All stories link URL', 'type' => 'url', 'default' => '/jumps'],
                    [
                        'key' => 'cards',
                        'label' => 'Story cards',
                        'type' => 'repeatable',
                        'item_fields' => [
                            ['key' => 'image', 'label' => 'Card image', 'type' => 'image'],
                            ['key' => 'category', 'label' => 'Category', 'type' => 'text'],
                            ['key' => 'title', 'label' => 'Title', 'type' => 'text'],
                            ['key' => 'meta', 'label' => 'Meta (date · time)', 'type' => 'text'],
                            ['key' => 'url', 'label' => 'Link', 'type' => 'url'],
                            ['key' => 'featured', 'label' => 'Featured card (large)', 'type' => 'checkbox'],
                        ],
                        'default' => [
                            ['image' => 'assets/images/stories-img-01.png', 'category' => 'Manifesto', 'title' => 'Don’t Let the Bastards Grind You Down', 'meta' => 'Dec 30, 2025 · 2 min', 'url' => '/jumps', 'featured' => true],
                            ['image' => 'assets/images/stories-img-02.png', 'category' => 'Personal', 'title' => 'Letters I Never Sent', 'meta' => 'Dec 30, 2025 · 1 min', 'url' => '/jumps', 'featured' => false],
                            ['image' => 'assets/images/stories-img-03.png', 'category' => 'Travel', 'title' => 'The Camino: Walking Into Myself', 'meta' => 'Nov 12, 2025 · 5 min', 'url' => '/jumps', 'featured' => false],
                        ],
                    ],
                ],
            ],
            'identity_artifacts' => [
                'fields' => [
                    ['key' => 'scene_label', 'label' => 'Scene label', 'type' => 'text'],
                    ['key' => 'scene_rest', 'label' => 'Scene rest', 'type' => 'text'],
                    ['key' => 'title_line_1', 'label' => 'Title line 1', 'type' => 'text'],
                    ['key' => 'title_line_2', 'label' => 'Title accent', 'type' => 'text'],
                    ['key' => 'sub', 'label' => 'Subtitle', 'type' => 'textarea'],
                    ['key' => 'browse_label', 'label' => 'Browse link label', 'type' => 'text'],
                ],
            ],
            'insta_gallery' => [
                'fields' => [
                    ['key' => 'handle_label', 'label' => 'Instagram handle label', 'type' => 'text', 'default' => '@villamanmercedes'],
                    ['key' => 'handle_url', 'label' => 'Instagram profile URL', 'type' => 'url', 'default' => 'https://www.instagram.com/villamanmercedes/'],
                    [
                        'key' => 'top_images',
                        'label' => 'Top row images',
                        'type' => 'repeatable',
                        'item_fields' => [
                            ['key' => 'src', 'label' => 'Image', 'type' => 'image'],
                        ],
                        'default' => [
                            ['src' => 'assets/images/slider-img-01.png'],
                            ['src' => 'assets/images/slider-img-02.png'],
                            ['src' => 'assets/images/slider-images/01.png'],
                            ['src' => 'assets/images/slider-images/02.png'],
                            ['src' => 'assets/images/slider-images/03.png'],
                            ['src' => 'assets/images/slider-images/04.png'],
                            ['src' => 'assets/images/slider-images/05.png'],
                            ['src' => 'assets/images/slider-images/06.png'],
                            ['src' => 'assets/images/stories-img-01.png'],
                            ['src' => 'assets/images/image-02.png'],
                            ['src' => 'assets/images/image-03.png'],
                            ['src' => 'assets/images/image-04.png'],
                        ],
                    ],
                    [
                        'key' => 'bottom_images',
                        'label' => 'Bottom row images',
                        'type' => 'repeatable',
                        'item_fields' => [
                            ['key' => 'src', 'label' => 'Image', 'type' => 'image'],
                        ],
                        'default' => [
                            ['src' => 'assets/images/slider-images/07.png'],
                            ['src' => 'assets/images/slider-images/08.png'],
                            ['src' => 'assets/images/slider-images/09.png'],
                            ['src' => 'assets/images/slider-images/10.png'],
                            ['src' => 'assets/images/slider-images/11.png'],
                            ['src' => 'assets/images/slider-img-03.png'],
                            ['src' => 'assets/images/slider-img-04.png'],
                            ['src' => 'assets/images/stories-img-02.png'],
                            ['src' => 'assets/images/stories-img-03.png'],
                            ['src' => 'assets/images/pen.png'],
                            ['src' => 'assets/images/image-05.png'],
                            ['src' => 'assets/images/image-06.png'],
                            ['src' => 'assets/images/image-07.png'],
                            ['src' => 'assets/images/image-08.png'],
                        ],
                    ],
                ],
            ],
            'newsletter' => [
                'fields' => [
                    ['key' => 'kicker', 'label' => 'Kicker', 'type' => 'text'],
                    ['key' => 'heading', 'label' => 'Heading', 'type' => 'text'],
                    ['key' => 'sub', 'label' => 'Subtitle', 'type' => 'textarea'],
                    ['key' => 'button_label', 'label' => 'Button label', 'type' => 'text'],
                    ['key' => 'placeholder', 'label' => 'Email placeholder', 'type' => 'text'],
                    ['key' => 'background_image', 'label' => 'Background image', 'type' => 'image', 'default' => 'assets/images/new-letter-bg.png'],
                ],
            ],
            'scene_v' => [
                'fields' => [
                    ['key' => 'scene_label', 'label' => 'Scene label (left)', 'type' => 'text', 'default' => 'Scene V'],
                    ['key' => 'scene_rest', 'label' => 'Scene rest (right)', 'type' => 'text', 'default' => '— The Connection'],
                    ['key' => 'heading', 'label' => 'Heading', 'type' => 'textarea', 'default' => 'Find NOTaBENZ'],
                    ['key' => 'heading_accent', 'label' => 'Accent heading', 'type' => 'textarea', 'default' => 'You just entered a world.'],
                    ['key' => 'sub', 'label' => 'Body paragraph', 'type' => 'textarea', 'default' => 'Follow the work across platforms.'],
                    ['key' => 'cta_primary_label', 'label' => 'Primary CTA label', 'type' => 'text', 'default' => 'Enter the full world'],
                    ['key' => 'cta_primary_url', 'label' => 'Primary CTA URL', 'type' => 'url', 'default' => '/journey'],
                    ['key' => 'cta_secondary_label', 'label' => 'Secondary CTA label', 'type' => 'text', 'default' => 'Send a message'],
                    ['key' => 'cta_secondary_url', 'label' => 'Secondary CTA URL', 'type' => 'url', 'default' => '/hello'],
                    ['key' => 'background_image', 'label' => 'Background image', 'type' => 'image', 'default' => 'assets/images/scene-v-bg-image.png'],
                    ['key' => 'divider_image', 'label' => 'Divider image', 'type' => 'image', 'default' => 'assets/images/center-line.png'],
                    [
                        'key' => 'socials',
                        'label' => 'Social links',
                        'type' => 'repeatable',
                        'item_fields' => [
                            ['key' => 'label', 'label' => 'Label', 'type' => 'text'],
                            ['key' => 'url', 'label' => 'URL', 'type' => 'url'],
                            ['key' => 'icon', 'label' => 'Icon image', 'type' => 'image', 'preview' => 'icon'],
                        ],
                        'default' => [
                            ['label' => 'Facebook', 'url' => '#', 'icon' => 'assets/images/social-icon-01.png'],
                            ['label' => 'Instagram', 'url' => 'https://www.instagram.com/villamanmercedes/', 'icon' => 'assets/images/social-icon-02.png'],
                            ['label' => 'TikTok', 'url' => '#', 'icon' => 'assets/images/social-icon-03.png'],
                            ['label' => 'YouTube', 'url' => '#', 'icon' => 'assets/images/social-icon-04.png'],
                            ['label' => 'X', 'url' => '#', 'icon' => 'assets/images/social-icon-05.png'],
                        ],
                    ],
                ],
            ],
            'body' => [
                'fields' => [
                    ['key' => 'kicker', 'label' => 'Kicker', 'type' => 'text'],
                    ['key' => 'heading', 'label' => 'Heading', 'type' => 'text'],
                    ['key' => 'heading_accent', 'label' => 'Heading accent', 'type' => 'text'],
                    ['key' => 'intro', 'label' => 'Intro', 'type' => 'html'],
                    ['key' => 'content', 'label' => 'Body HTML / text', 'type' => 'html'],
                    ['key' => 'background_image', 'label' => 'Section background image', 'type' => 'image'],
                    ['key' => 'image', 'label' => 'Feature image', 'type' => 'image'],
                ],
            ],
            'glance' => [
                'fields' => [
                    ['key' => 'heading', 'label' => 'Heading', 'type' => 'text'],
                    ['key' => 'intro', 'label' => 'Intro', 'type' => 'textarea'],
                    [
                        'key' => 'cards',
                        'label' => 'Cards',
                        'type' => 'repeatable',
                        'item_fields' => [
                            ['key' => 'number', 'label' => 'Number', 'type' => 'text'],
                            ['key' => 'title', 'label' => 'Title', 'type' => 'text'],
                            ['key' => 'body', 'label' => 'Body', 'type' => 'textarea'],
                        ],
                    ],
                ],
            ],
            'story' => [
                'fields' => [
                    ['key' => 'kicker', 'label' => 'Kicker', 'type' => 'text'],
                    ['key' => 'heading', 'label' => 'Heading', 'type' => 'text'],
                    ['key' => 'heading_accent', 'label' => 'Heading accent', 'type' => 'text'],
                    ['key' => 'body', 'label' => 'Body HTML / text', 'type' => 'html'],
                    ['key' => 'image', 'label' => 'Story image', 'type' => 'image', 'default' => 'assets/images/client-gif.gif'],
                    ['key' => 'founder_label', 'label' => 'Founder badge label', 'type' => 'text'],
                    ['key' => 'founder_name', 'label' => 'Founder name', 'type' => 'text'],
                    ['key' => 'founder_role', 'label' => 'Founder role', 'type' => 'text'],
                    ['key' => 'cta_primary_label', 'label' => 'Primary CTA label', 'type' => 'text', 'default' => 'See the scroll story'],
                    ['key' => 'cta_primary_url', 'label' => 'Primary CTA URL', 'type' => 'url', 'default' => '/#scroll-story'],
                    ['key' => 'cta_secondary_label', 'label' => 'Secondary CTA label', 'type' => 'text', 'default' => 'Interview & press'],
                    ['key' => 'cta_secondary_url', 'label' => 'Secondary CTA URL', 'type' => 'url', 'default' => 'mailto:info@notabenz.com'],
                ],
            ],
            'faq' => [
                'fields' => [
                    ['key' => 'kicker', 'label' => 'Kicker', 'type' => 'text', 'default' => 'Questions'],
                    ['key' => 'heading', 'label' => 'Heading', 'type' => 'text', 'default' => 'Before you dive in'],
                    [
                        'key' => 'items',
                        'label' => 'Questions',
                        'type' => 'repeatable',
                        'item_fields' => [
                            ['key' => 'question', 'label' => 'Question', 'type' => 'text'],
                            ['key' => 'answer', 'label' => 'Answer', 'type' => 'textarea'],
                        ],
                        'default' => [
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
                ],
            ],
            'cta' => [
                'fields' => [
                    ['key' => 'heading', 'label' => 'Heading', 'type' => 'text'],
                    ['key' => 'paragraph', 'label' => 'Paragraph', 'type' => 'html'],
                    ['key' => 'cta_primary_label', 'label' => 'Primary CTA label', 'type' => 'text'],
                    ['key' => 'cta_primary_url', 'label' => 'Primary CTA URL', 'type' => 'url', 'default' => '/'],
                    ['key' => 'cta_secondary_label', 'label' => 'Secondary CTA label', 'type' => 'text'],
                    ['key' => 'cta_secondary_url', 'label' => 'Secondary CTA URL', 'type' => 'url', 'default' => '/hello'],
                ],
            ],
            'chapters' => [
                'fields' => [
                    ['key' => 'kicker', 'label' => 'Kicker', 'type' => 'text'],
                    ['key' => 'heading', 'label' => 'Heading', 'type' => 'text'],
                    ['key' => 'intro', 'label' => 'Intro', 'type' => 'html'],
                    [
                        'key' => 'items',
                        'label' => 'Chapters',
                        'type' => 'repeatable',
                        'item_fields' => [
                            ['key' => 'number', 'label' => 'Number (I, II…)', 'type' => 'text'],
                            ['key' => 'title', 'label' => 'Title', 'type' => 'text'],
                            ['key' => 'summary', 'label' => 'Summary', 'type' => 'textarea'],
                            ['key' => 'image', 'label' => 'Image', 'type' => 'image'],
                        ],
                        'default' => [
                            ['number' => 'I', 'title' => 'The Origin', 'summary' => 'Dominican roots, a refusal of the ordinary, and a voice sharpened between continents.', 'image' => 'assets/images/slider-img-01.png'],
                            ['number' => 'II', 'title' => 'The Road', 'summary' => 'Travel as research — evidence from the Camino, Havana, Lisbon, and every line walked on purpose.', 'image' => 'assets/images/slider-img-02.png'],
                            ['number' => 'III', 'title' => 'The Art', 'summary' => 'Street and conceptual work — language as canvas, meaning in the gap between said and meant.', 'image' => 'assets/images/slider-img-03.png'],
                            ['number' => 'IV', 'title' => 'The Philosophy', 'summary' => 'Identity built word by word — an open door to the world NOTaBENZ is building with readers.', 'image' => 'assets/images/slider-img-04.png'],
                        ],
                    ],
                    ['key' => 'item_link_label', 'label' => 'Chapter link label', 'type' => 'text', 'default' => 'Experience in scroll'],
                    ['key' => 'item_link_url', 'label' => 'Chapter link URL', 'type' => 'url', 'default' => '/#scroll-story'],
                    ['key' => 'side_image', 'label' => 'Side / expect image (legacy)', 'type' => 'image', 'default' => 'assets/images/nota-a-benz-profile-01.jpg'],
                    ['key' => 'side_caption', 'label' => 'Side image caption (legacy)', 'type' => 'textarea'],
                ],
            ],
            'animated_slider' => [
                'fields' => [
                    [
                        'key' => 'images',
                        'label' => 'Slide images',
                        'type' => 'repeatable',
                        'item_fields' => [
                            ['key' => 'src', 'label' => 'Image', 'type' => 'image'],
                        ],
                        'default' => array_map(
                            fn ($n) => ['src' => 'assets/images/carpedeim/animated-slider/'.str_pad((string) $n, 2, '0', STR_PAD_LEFT).'.jpg'],
                            range(1, 12)
                        ),
                    ],
                ],
            ],
            'parallax' => [
                'fields' => [
                    ['key' => 'image', 'label' => 'Image', 'type' => 'image', 'default' => 'assets/images/carpedeim/banner-01.avif'],
                ],
            ],
            'scenes' => [
                'fields' => [
                    ['key' => 'heading', 'label' => 'Heading', 'type' => 'text', 'default' => 'SCENES AND COMPOSITIONS'],
                    ['key' => 'background_image', 'label' => 'Banner background image', 'type' => 'image', 'default' => 'assets/images/carpedeim/banner-02.avif'],
                ],
            ],
            'gallery' => [
                'fields' => [
                    ['key' => 'heading', 'label' => 'Heading', 'type' => 'text', 'default' => 'MI CAMINO'],
                    ['key' => 'background_image', 'label' => 'Banner background image', 'type' => 'image', 'default' => 'assets/images/carpedeim/banner-03.avif'],
                    [
                        'key' => 'images',
                        'label' => 'Gallery images',
                        'type' => 'repeatable',
                        'item_fields' => [
                            ['key' => 'src', 'label' => 'Image', 'type' => 'image'],
                        ],
                        'default' => array_map(
                            fn ($n) => ['src' => 'assets/images/carpedeim/gallery/'.str_pad((string) $n, 2, '0', STR_PAD_LEFT).'.avif'],
                            range(1, 4)
                        ),
                    ],
                ],
            ],
            'triple_slider' => [
                'fields' => [
                    [
                        'key' => 'images',
                        'label' => 'Images',
                        'type' => 'repeatable',
                        'item_fields' => [
                            ['key' => 'src', 'label' => 'Image', 'type' => 'image'],
                        ],
                        'default' => array_map(
                            fn ($n) => ['src' => 'assets/images/carpedeim/slider/'.str_pad((string) $n, 2, '0', STR_PAD_LEFT).'.avif'],
                            range(1, 4)
                        ),
                    ],
                ],
            ],
            'pillars' => [
                'fields' => [
                    ['key' => 'kicker', 'label' => 'Kicker', 'type' => 'text', 'default' => 'How the work shows up'],
                    ['key' => 'heading', 'label' => 'Heading', 'type' => 'text', 'default' => 'Three doors into the same house'],
                    ['key' => 'intro', 'label' => 'Intro', 'type' => 'textarea', 'default' => 'Each pillar feeds the others — none are silos. Pick an entry; the voice stays consistent.'],
                    [
                        'key' => 'items',
                        'label' => 'Pillars',
                        'type' => 'repeatable',
                        'item_fields' => [
                            ['key' => 'image', 'label' => 'Image', 'type' => 'image'],
                            ['key' => 'label', 'label' => 'Label (Pillar I…)', 'type' => 'text'],
                            ['key' => 'title', 'label' => 'Title', 'type' => 'text'],
                            ['key' => 'body', 'label' => 'Body', 'type' => 'textarea'],
                        ],
                        'default' => [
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
                ],
            ],
            'form_copy' => [
                'fields' => [
                    ['key' => 'heading', 'label' => 'Heading', 'type' => 'text'],
                    ['key' => 'intro', 'label' => 'Intro', 'type' => 'html'],
                ],
            ],
            'location' => [
                'fields' => [
                    ['key' => 'label', 'label' => 'Label', 'type' => 'text'],
                    ['key' => 'address', 'label' => 'Address', 'type' => 'text'],
                    ['key' => 'email', 'label' => 'Email', 'type' => 'text'],
                    ['key' => 'map_embed_query', 'label' => 'Google Maps query', 'type' => 'text'],
                ],
            ],
            'banner' => [
                'fields' => [
                    ['key' => 'heading', 'label' => 'Heading', 'type' => 'text'],
                    ['key' => 'background_image', 'label' => 'Background image', 'type' => 'image', 'default' => 'assets/images/image-08.png'],
                ],
            ],
        ];
    }

    /**
     * @return list<array<string, mixed>>
     */
    public static function fieldsFor(string $type, ?string $template = null): array
    {
        $fields = static::all()[$type]['fields'] ?? [
            ['key' => 'heading', 'label' => 'Heading', 'type' => 'text'],
            ['key' => 'paragraph', 'label' => 'Paragraph', 'type' => 'html'],
        ];

        if ($template === null || $template === '') {
            return $fields;
        }

        return array_values(array_filter($fields, function (array $field) use ($template) {
            $only = $field['templates'] ?? null;
            if (! is_array($only) || $only === []) {
                return true;
            }

            return in_array($template, $only, true);
        }));
    }

    /**
     * Resolve string default for a field, optionally template-aware.
     */
    public static function fieldDefault(array $field, ?string $template = null): string
    {
        $byTemplate = $field['default_by_template'] ?? null;
        if (is_array($byTemplate) && $template !== null && isset($byTemplate[$template]) && is_string($byTemplate[$template])) {
            return $byTemplate[$template];
        }

        return (isset($field['default']) && is_string($field['default'])) ? $field['default'] : '';
    }

    /**
     * @return array<string, mixed>
     */
    public static function defaultContent(string $type, ?string $template = null): array
    {
        $content = [];
        foreach (static::fieldsFor($type, $template) as $field) {
            if (($field['type'] ?? '') === 'repeatable') {
                $content[$field['key']] = (! empty($field['default']) && is_array($field['default']))
                    ? array_values($field['default'])
                    : [];
            } elseif (($field['type'] ?? '') === 'checkbox') {
                $content[$field['key']] = (bool) ($field['default'] ?? false);
            } else {
                $content[$field['key']] = static::fieldDefault($field, $template);
            }
        }

        return $content;
    }
}
