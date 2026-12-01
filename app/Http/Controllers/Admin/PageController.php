<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\PageSection;
use App\Support\PageTemplates;
use App\Support\SectionSchemas;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PageController extends Controller
{
    public function index(): View
    {
        $pages = Page::query()
            ->withCount('sections')
            ->orderBy('sort_order')
            ->orderBy('title')
            ->get();

        return view('screens.admin.pages.index', [
            'pages' => $pages,
            'templates' => PageTemplates::labels(),
        ]);
    }

    public function create(): View
    {
        return view('screens.admin.pages.create', [
            'templates' => PageTemplates::labels(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', 'unique:pages,slug'],
            'template' => ['required', 'string', Rule::in(array_keys(PageTemplates::all()))],
            'status' => ['required', Rule::in(['draft', 'published'])],
            'seo_title' => ['nullable', 'string', 'max:255'],
            'seo_description' => ['nullable', 'string'],
            'seo_keywords' => ['nullable', 'string', 'max:255'],
            'canonical_url' => ['nullable', 'string', 'max:500'],
        ]);

        $slug = Str::slug($validated['slug']);
        if ($slug === '' || PageTemplates::isReservedSlug($slug)) {
            throw ValidationException::withMessages([
                'slug' => __('This slug is reserved. Choose another.'),
            ]);
        }

        $page = DB::transaction(function () use ($validated, $slug) {
            $maxSort = (int) Page::query()->max('sort_order');

            $page = Page::create([
                'title' => $validated['title'],
                'slug' => $slug,
                'template' => $validated['template'],
                'status' => $validated['status'],
                'seo_title' => $validated['seo_title'] ?? null,
                'seo_description' => $validated['seo_description'] ?? null,
                'seo_keywords' => $validated['seo_keywords'] ?? null,
                'canonical_url' => $validated['canonical_url'] ?? null,
                'is_system' => false,
                'sort_order' => $maxSort + 1,
                'published_at' => $validated['status'] === 'published' ? now() : null,
            ]);

            foreach (PageTemplates::defaultSections($page->template) as $row) {
                $page->sections()->create($row);
            }

            return $page;
        });

        return redirect()
            ->route('pages.edit', $page)
            ->with('success', __('Page created. Edit sections below.'));
    }

    public function edit(Page $page): View
    {
        $page->load(['sections' => fn ($q) => $q->orderBy('sort_order')]);

        // Ensure every template section exists, and keep dashboard tabs in frontend page order.
        $expected = PageTemplates::defaultSections($page->template);
        $byType = $page->sections->keyBy('type');

        foreach ($expected as $row) {
            $existing = $byType->get($row['type']);
            if (! $existing) {
                $page->sections()->create($row);
                continue;
            }

            $updates = [];
            if ((int) $existing->sort_order !== (int) $row['sort_order']) {
                $updates['sort_order'] = $row['sort_order'];
            }
            if (($existing->label ?? '') !== ($row['label'] ?? $existing->label)) {
                $updates['label'] = $row['label'];
            }
            if ($updates !== []) {
                $existing->update($updates);
            }
        }

        $page->load(['sections' => fn ($q) => $q->orderBy('sort_order')]);

        return view('screens.admin.pages.edit', [
            'page' => $page,
            'templates' => PageTemplates::labels(),
            'sectionSchemas' => SectionSchemas::all(),
        ]);
    }

    public function uploadMedia(Request $request): JsonResponse
    {
        $type = $request->input('type', 'image');

        if ($type === 'video') {
            $request->validate([
                'file' => ['required', 'file', 'max:51200', 'mimes:mp4,webm,mov,qt'],
            ]);
        } else {
            $request->validate([
                'file' => ['required', 'file', 'max:12288', 'mimes:jpeg,jpg,png,gif,webp,bmp,avif'],
            ]);
        }

        $folder = $type === 'video' ? 'pages/videos' : 'pages/images';
        $path = $request->file('file')->store($folder, 'public');
        $publicPath = '/storage/'.ltrim(str_replace('\\', '/', $path), '/');

        return response()->json([
            'success' => true,
            'url' => $publicPath,
            'stored_url' => $publicPath,
        ]);
    }

    public function update(Request $request, Page $page): RedirectResponse
    {
        $rules = [
            'title' => ['required', 'string', 'max:255'],
            'status' => ['required', Rule::in(['draft', 'published'])],
            'seo_title' => ['nullable', 'string', 'max:255'],
            'seo_description' => ['nullable', 'string'],
            'seo_keywords' => ['nullable', 'string', 'max:255'],
            'canonical_url' => ['nullable', 'string', 'max:500'],
            'og_title' => ['nullable', 'string', 'max:255'],
            'og_description' => ['nullable', 'string'],
            'og_image' => ['nullable', 'string', 'max:500'],
            'sections' => ['nullable', 'array'],
            'sections.*.id' => ['nullable', 'integer'],
            'sections.*.type' => ['required', 'string', 'max:100'],
            'sections.*.label' => ['nullable', 'string', 'max:255'],
            'sections.*.sort_order' => ['nullable', 'integer', 'min:0'],
            'sections.*.is_enabled' => ['nullable'],
            'sections.*.content' => ['nullable', 'array'],
        ];

        if (! $page->is_system) {
            $rules['slug'] = [
                'required',
                'string',
                'max:255',
                'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                Rule::unique('pages', 'slug')->ignore($page->id),
            ];
        }

        $validated = $request->validate($rules);

        if (! $page->is_system && isset($validated['slug'])) {
            $slug = Str::slug($validated['slug']);
            if ($slug === '' || PageTemplates::isReservedSlug($slug)) {
                throw ValidationException::withMessages([
                    'slug' => __('This slug is reserved. Choose another.'),
                ]);
            }
            $validated['slug'] = $slug;
        }

        DB::transaction(function () use ($validated, $page) {
            $payload = [
                'title' => $validated['title'],
                'status' => $validated['status'],
                'seo_title' => $validated['seo_title'] ?? null,
                'seo_description' => $validated['seo_description'] ?? null,
                'seo_keywords' => $validated['seo_keywords'] ?? null,
                'canonical_url' => $validated['canonical_url'] ?? null,
                'og_title' => $validated['og_title'] ?? null,
                'og_description' => $validated['og_description'] ?? null,
                'og_image' => array_key_exists('og_image', $validated) ? ($validated['og_image'] ?? null) : $page->og_image,
                'published_at' => $validated['status'] === 'published'
                    ? ($page->published_at ?? now())
                    : $page->published_at,
            ];
            if (! $page->is_system && isset($validated['slug'])) {
                $payload['slug'] = $validated['slug'];
            }

            $page->update($payload);

            foreach ($validated['sections'] ?? [] as $i => $row) {
                $content = is_array($row['content'] ?? null) ? $row['content'] : [];
                $content = $this->normalizeRepeatables($content);

                // Preserve keys for fields hidden on this template (e.g. background_video on non-home).
                if (! empty($row['id'])) {
                    $existing = PageSection::query()
                        ->where('page_id', $page->id)
                        ->where('id', $row['id'])
                        ->first();
                    if ($existing) {
                        $allowedKeys = collect(SectionSchemas::fieldsFor($row['type'], $page->template))
                            ->pluck('key')
                            ->all();
                        $kept = is_array($existing->content) ? $existing->content : [];
                        foreach ($kept as $k => $v) {
                            if (! in_array($k, $allowedKeys, true) && ! array_key_exists($k, $content)) {
                                $content[$k] = $v;
                            }
                        }
                    }
                }

                $payload = [
                    'label' => $row['label'] ?? $row['type'],
                    'sort_order' => (int) ($row['sort_order'] ?? $i),
                    'is_enabled' => filter_var($row['is_enabled'] ?? false, FILTER_VALIDATE_BOOLEAN),
                    // Keep intentional empties as "" so frontend cms_text() does not revive schema fallbacks.
                    'content' => $this->normalizeContentEmpties($content),
                ];

                if (! empty($row['id'])) {
                    $section = PageSection::query()
                        ->where('page_id', $page->id)
                        ->where('id', $row['id'])
                        ->first();

                    // Model update applies array→JSON casts (query builder update does not).
                    if ($section) {
                        $section->update($payload);
                    }
                } else {
                    PageSection::create([
                        'page_id' => $page->id,
                        'type' => $row['type'],
                        ...$payload,
                    ]);
                }
            }
        });

        return redirect()
            ->route('pages.edit', $page)
            ->with('success', __('Page updated successfully.'));
    }

    public function destroy(Page $page): RedirectResponse
    {
        if ($page->is_system) {
            return redirect()
                ->route('pages.index')
                ->with('success', __('System pages cannot be deleted.'));
        }

        $page->delete();

        return redirect()
            ->route('pages.index')
            ->with('success', __('Page deleted.'));
    }

    /**
     * Drop empty repeatable rows so admin "Add item" blanks don't pollute JSON.
     *
     * @param  array<string, mixed>  $content
     * @return array<string, mixed>
     */
    private function normalizeRepeatables(array $content): array
    {
        foreach ($content as $key => $value) {
            if (! is_array($value) || $value === []) {
                continue;
            }
            // Heuristic: list of assoc arrays = repeatable
            if (array_is_list($value) && isset($value[0]) && is_array($value[0])) {
                $content[$key] = array_values(array_filter($value, function ($item) {
                    if (! is_array($item)) {
                        return false;
                    }
                    foreach ($item as $v) {
                        if (is_string($v) && trim($v) !== '') {
                            return true;
                        }
                        if (! is_string($v) && $v !== null && $v !== '') {
                            return true;
                        }
                    }

                    return false;
                }));
            }
        }

        return $content;
    }

    /**
     * ConvertEmptyStringsToNull turns cleared textareas into null. Persist "" instead
     * so the key remains and cms_text() treats it as intentionally empty (no fallback).
     *
     * @param  array<string, mixed>  $content
     * @return array<string, mixed>
     */
    private function normalizeContentEmpties(array $content): array
    {
        foreach ($content as $key => $value) {
            if ($value === null) {
                $content[$key] = '';
                continue;
            }
            if (is_array($value)) {
                $content[$key] = $this->normalizeContentEmpties($value);
            }
        }

        return $content;
    }
}
