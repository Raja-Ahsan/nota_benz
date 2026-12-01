<?php

namespace Database\Seeders;

use App\Models\Page;
use App\Models\PageSection;
use App\Support\PageTemplates;
use Illuminate\Database\Seeder;

/**
 * Live-safe: only Identity FAQs + The Thread (milestones).
 * Does not touch other pages/sections.
 *
 *   php artisan db:seed --class=IdentityFaqThreadSeeder
 */
class IdentityFaqThreadSeeder extends Seeder
{
    public function run(): void
    {
        $page = Page::query()->where('slug', 'identity')->first();

        if (! $page) {
            $this->command?->warn('Identity page not found — run PageContentSeeder first.');

            return;
        }

        $order = collect(PageTemplates::defaultSections('identity'))
            ->keyBy('type');

        foreach ($this->sections() as $type => $payload) {
            $base = $order->get($type);
            $existing = PageSection::query()
                ->where('page_id', $page->id)
                ->where('type', $type)
                ->first();

            if (! $existing) {
                PageSection::create([
                    'page_id' => $page->id,
                    'type' => $type,
                    'label' => $base['label'] ?? $payload['label'],
                    'sort_order' => $base['sort_order'] ?? $payload['sort_order'],
                    'is_enabled' => true,
                    'content' => $payload['content'],
                ]);

                $this->command?->info("Created Identity section: {$type}");

                continue;
            }

            $merged = is_array($existing->content) ? $existing->content : [];
            foreach ($payload['content'] as $key => $value) {
                if (! array_key_exists($key, $merged)) {
                    $merged[$key] = $value;
                }
            }

            $existing->update([
                'label' => $base['label'] ?? $existing->label ?: $payload['label'],
                'sort_order' => $base['sort_order'] ?? $existing->sort_order,
                'content' => $merged,
            ]);

            $this->command?->info("Synced Identity section: {$type}");
        }
    }

    /**
     * @return array<string, array{label: string, sort_order: int, content: array<string, mixed>}>
     */
    private function sections(): array
    {
        return [
            'milestones' => [
                'label' => 'The Thread',
                'sort_order' => 5,
                'content' => [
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
            ],
            'faq' => [
                'label' => 'FAQs',
                'sort_order' => 7,
                'content' => [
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
            ],
        ];
    }
}
