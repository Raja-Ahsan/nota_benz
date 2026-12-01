<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Enquiry;
use App\Models\NewsletterSubscriber;
use App\Models\Order;
use App\Models\Page;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();
        $isAdmin = $user && $user->role === config('roles.admin');

        if ($isAdmin) {
            $pendingStatuses = ['pending', 'processing'];

            $stats = [
                'totalUsers' => User::query()->count(),
                'totalOrders' => Order::query()->count(),
                'pendingOrders' => Order::query()->whereIn('order_status', $pendingStatuses)->count(),
                'totalRevenue' => (float) Order::query()
                    ->whereNotIn('order_status', ['cancelled'])
                    ->sum('total'),
                'totalProducts' => Product::query()->count(),
                'totalCategories' => ProductCategory::query()->count(),
                'totalPages' => Page::query()->count(),
                'publishedPages' => Page::query()->where('status', 'published')->count(),
                'totalBlogs' => Blog::query()->count(),
                'publishedBlogs' => Blog::query()->published()->count(),
                'totalEnquiries' => Enquiry::query()->count(),
                'newEnquiries' => Enquiry::query()->where('status', 'new')->count(),
                'totalSubscribers' => NewsletterSubscriber::query()->count(),
            ];

            $recentOrders = Order::query()
                ->with('user:id,name,email')
                ->latest('id')
                ->limit(6)
                ->get();

            $recentEnquiries = Enquiry::query()
                ->latest('id')
                ->limit(5)
                ->get();

            $recentBlogs = Blog::query()
                ->latest('id')
                ->limit(4)
                ->get(['id', 'title', 'slug', 'is_published', 'published_at', 'created_at']);

            return view('screens.admin.dashboard.admin', [
                'isAdmin' => true,
                'stats' => $stats,
                'recentOrders' => $recentOrders,
                'recentEnquiries' => $recentEnquiries,
                'recentBlogs' => $recentBlogs,
            ]);
        }

        $myOrders = Order::query()
            ->where('user_id', $user->id)
            ->latest('id')
            ->limit(6)
            ->get();

        return view('screens.admin.dashboard.admin', [
            'isAdmin' => false,
            'stats' => [
                'myOrdersCount' => Order::query()->where('user_id', $user->id)->count(),
                'myPendingOrders' => Order::query()
                    ->where('user_id', $user->id)
                    ->whereIn('order_status', ['pending', 'processing'])
                    ->count(),
                'mySpend' => (float) Order::query()
                    ->where('user_id', $user->id)
                    ->whereNotIn('order_status', ['cancelled'])
                    ->sum('total'),
            ],
            'recentOrders' => $myOrders,
        ]);
    }
}
