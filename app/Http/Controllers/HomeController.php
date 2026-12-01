<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Product;
use App\Support\CmsPage;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;

class HomeController extends Controller
{
    public function index(): View
    {
        $cms = CmsPage::load('home');

        return view('screens.web.home.index', [
            'galleryProducts' => $this->featuredGalleryProducts(),
            'featuredBlogs' => $this->featuredHomeBlogs(),
            'cmsPage' => $cms['page'],
            'sections' => $cms['sections'],
        ]);
    }

    /**
     * Active products marked Featured in admin (Objects of Desire).
     *
     * @return Collection<int, Product>
     */
    protected function featuredGalleryProducts(): Collection
    {
        return Product::query()
            ->where('status', 'active')
            ->where('is_featured', true)
            ->with(['category', 'images' => fn ($q) => $q->orderBy('sort_order'), 'productType'])
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->limit(4)
            ->get();
    }

    /**
     * Published blogs marked Featured in admin (Stories from the Field).
     *
     * @return Collection<int, Blog>
     */
    protected function featuredHomeBlogs(): Collection
    {
        return Blog::query()
            ->with('category')
            ->published()
            ->featured()
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->limit(Blog::MAX_FEATURED)
            ->get();
    }
}
