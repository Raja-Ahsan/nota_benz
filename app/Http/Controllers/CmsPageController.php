<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\Page;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Support\PageTemplates;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class CmsPageController extends Controller
{
    public function show(Request $request, string $slug): View
    {
        if (PageTemplates::isReservedSlug($slug)) {
            throw new NotFoundHttpException;
        }

        $page = Page::publishedBySlug($slug);
        if (! $page || $page->is_system) {
            // System pages keep dedicated routes; catch-all is for custom pages only.
            throw new NotFoundHttpException;
        }

        $sections = $page->sectionMap();
        $data = [
            'cmsPage' => $page,
            'sections' => $sections,
        ];

        return view(PageTemplates::viewFor($page->template), array_merge($data, $this->extraViewData($request, $page->template)));
    }

    /**
     * @return array<string, mixed>
     */
    private function extraViewData(Request $request, string $template): array
    {
        return match ($template) {
            'home' => [
                'galleryProducts' => Product::query()
                    ->where('status', 'active')
                    ->where('is_featured', true)
                    ->with(['category', 'images' => fn ($q) => $q->orderBy('sort_order'), 'productType'])
                    ->orderByDesc('updated_at')
                    ->orderByDesc('id')
                    ->limit(4)
                    ->get(),
                'featuredBlogs' => Blog::query()
                    ->with('category')
                    ->published()
                    ->featured()
                    ->orderByDesc('updated_at')
                    ->orderByDesc('id')
                    ->limit(Blog::MAX_FEATURED)
                    ->get(),
            ],
            'artifacts' => [
                'products' => Product::query()
                    ->where('status', 'active')
                    ->with(['category', 'images' => fn ($q) => $q->orderBy('sort_order'), 'productType'])
                    ->orderByDesc('id')
                    ->paginate(16),
                'categories' => ProductCategory::query()
                    ->where('status', 'active')
                    ->where('slug', '!=', 'all-products')
                    ->orderBy('name')
                    ->get(),
            ],
            'jumps' => [
                'categories' => BlogCategory::query()
                    ->where('status', 'active')
                    ->orderBy('sort_order')
                    ->orderBy('name')
                    ->get(),
                'blogs' => Blog::query()
                    ->with('category')
                    ->published()
                    ->latest('published_at')
                    ->paginate(9),
                'activeCategory' => is_string($request->query('category')) ? $request->query('category') : null,
            ],
            default => [],
        };
    }
}
