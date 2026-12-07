{{-- Admin: storefront + CMS overview. Staff: personal order summary. --}}

@extends('layouts.admin.master')
@section('title', __('Dashboard'))

@section('content')
<div class="container-fluid row-gap-20 nb-dashboard">
    <div class="row">
        <div class="col-12">
            <div class="card nb-dash-hero mb-0">
                <div class="card-body d-flex flex-wrap align-items-center justify-content-between gap-3">
                    <div>
                        <p class="nb-dash-kicker mb-1">{{ __('Overview') }}</p>
                        <p class="mb-0 text-muted">
                            {{ $isAdmin ?? false
                                ? __('Store, content, and inbox at a glance.')
                                : __('Your recent orders and account activity.') }}
                        </p>
                    </div>
                    @if ($isAdmin ?? false)
                        <div class="nb-dash-hero-meta text-md-end">
                            <a href="{{ url('/') }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-light">
                                {{ __('View site') }}
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    @if ($isAdmin ?? false)
        <div class="row widget-grid">
            <div class="col-xxl-3 col-xl-3 col-sm-6">
                <a href="{{ route('orders.index') }}" class="nb-stat-link">
                    <div class="card nb-stat-card nb-stat-card--accent">
                        <div class="card-body">
                            <div class="nb-stat-top">
                                <span class="nb-stat-icon"><i class="fa-solid fa-bag-shopping"></i></span>
                                <span class="badge badge-light-warning">{{ number_format((int) ($stats['pendingOrders'] ?? 0)) }} {{ __('open') }}</span>
                            </div>
                            <span class="nb-stat-label">{{ __('Orders') }}</span>
                            <h3 class="nb-stat-value">{{ number_format((int) ($stats['totalOrders'] ?? 0)) }}</h3>
                            <p class="nb-stat-foot mb-0">${{ number_format((float) ($stats['totalRevenue'] ?? 0), 2) }} {{ __('revenue') }}</p>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-xxl-3 col-xl-3 col-sm-6">
                <a href="{{ route('users.index') }}" class="nb-stat-link">
                    <div class="card nb-stat-card">
                        <div class="card-body">
                            <div class="nb-stat-top">
                                <span class="nb-stat-icon nb-stat-icon--users"><i class="fa-solid fa-users"></i></span>
                            </div>
                            <span class="nb-stat-label">{{ __('Users') }}</span>
                            <h3 class="nb-stat-value">{{ number_format((int) ($stats['totalUsers'] ?? 0)) }}</h3>
                            <p class="nb-stat-foot mb-0">{{ __('Registered accounts') }}</p>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-xxl-3 col-xl-3 col-sm-6">
                <a href="{{ route('products.index') }}" class="nb-stat-link">
                    <div class="card nb-stat-card">
                        <div class="card-body">
                            <div class="nb-stat-top">
                                <span class="nb-stat-icon nb-stat-icon--products"><i class="fa-solid fa-box"></i></span>
                                <span class="badge badge-light-secondary">{{ number_format((int) ($stats['totalCategories'] ?? 0)) }} {{ __('cats') }}</span>
                            </div>
                            <span class="nb-stat-label">{{ __('Products') }}</span>
                            <h3 class="nb-stat-value">{{ number_format((int) ($stats['totalProducts'] ?? 0)) }}</h3>
                            <p class="nb-stat-foot mb-0">{{ __('Catalog items') }}</p>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-xxl-3 col-xl-3 col-sm-6">
                <a href="{{ route('enquiries.index') }}" class="nb-stat-link">
                    <div class="card nb-stat-card">
                        <div class="card-body">
                            <div class="nb-stat-top">
                                <span class="nb-stat-icon nb-stat-icon--inbox"><i class="fa-solid fa-envelope"></i></span>
                                @if (($stats['newEnquiries'] ?? 0) > 0)
                                    <span class="badge badge-light-info">{{ number_format((int) $stats['newEnquiries']) }} {{ __('new') }}</span>
                                @endif
                            </div>
                            <span class="nb-stat-label">{{ __('Enquiries') }}</span>
                            <h3 class="nb-stat-value">{{ number_format((int) ($stats['totalEnquiries'] ?? 0)) }}</h3>
                            <p class="nb-stat-foot mb-0">{{ __('Contact inbox') }}</p>
                        </div>
                    </div>
                </a>
            </div>
        </div>

        <div class="row widget-grid">
            <div class="col-xl-3 col-sm-6">
                <a href="{{ route('pages.index') }}" class="nb-stat-link">
                    <div class="card nb-mini-stat">
                        <div class="card-body d-flex align-items-center justify-content-between gap-2">
                            <div>
                                <span class="nb-stat-label">{{ __('Pages') }}</span>
                                <h4 class="mb-0">{{ number_format((int) ($stats['totalPages'] ?? 0)) }}</h4>
                            </div>
                            <span class="nb-mini-pill">{{ number_format((int) ($stats['publishedPages'] ?? 0)) }} {{ __('live') }}</span>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-xl-3 col-sm-6">
                <a href="{{ route('blogs.index') }}" class="nb-stat-link">
                    <div class="card nb-mini-stat">
                        <div class="card-body d-flex align-items-center justify-content-between gap-2">
                            <div>
                                <span class="nb-stat-label">{{ __('Blogs') }}</span>
                                <h4 class="mb-0">{{ number_format((int) ($stats['totalBlogs'] ?? 0)) }}</h4>
                            </div>
                            <span class="nb-mini-pill">{{ number_format((int) ($stats['publishedBlogs'] ?? 0)) }} {{ __('live') }}</span>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-xl-3 col-sm-6">
                <a href="{{ route('newsletter-subscribers.index') }}" class="nb-stat-link">
                    <div class="card nb-mini-stat">
                        <div class="card-body d-flex align-items-center justify-content-between gap-2">
                            <div>
                                <span class="nb-stat-label">{{ __('Subscribers') }}</span>
                                <h4 class="mb-0">{{ number_format((int) ($stats['totalSubscribers'] ?? 0)) }}</h4>
                            </div>
                            <span class="nb-mini-pill"><i class="fa-solid fa-newspaper"></i></span>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-xl-3 col-sm-6">
                <a href="{{ route('product-categories.index') }}" class="nb-stat-link">
                    <div class="card nb-mini-stat">
                        <div class="card-body d-flex align-items-center justify-content-between gap-2">
                            <div>
                                <span class="nb-stat-label">{{ __('Categories') }}</span>
                                <h4 class="mb-0">{{ number_format((int) ($stats['totalCategories'] ?? 0)) }}</h4>
                            </div>
                            <span class="nb-mini-pill"><i class="fa-solid fa-folder-tree"></i></span>
                        </div>
                    </div>
                </a>
            </div>
        </div>

        <div class="row">
            <div class="col-xl-8">
                <div class="card h-100">
                    <div class="card-header card-no-border d-flex align-items-center justify-content-between flex-wrap gap-2">
                        <div>
                            <h5 class="mb-0">{{ __('Recent orders') }}</h5>
                            <small class="text-muted">{{ __('Latest storefront checkouts') }}</small>
                        </div>
                        <a href="{{ route('orders.index') }}" class="btn btn-sm btn-primary">{{ __('All orders') }}</a>
                    </div>
                    <div class="card-body pt-0">
                        <div class="table-responsive custom-scrollbar">
                            <table class="table nb-dash-table mb-0">
                                <thead>
                                    <tr>
                                        <th>{{ __('Order') }}</th>
                                        <th>{{ __('Customer') }}</th>
                                        <th>{{ __('Status') }}</th>
                                        <th>{{ __('Total') }}</th>
                                        <th>{{ __('Date') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($recentOrders ?? [] as $order)
                                        @php
                                            $status = (string) $order->order_status;
                                            $statusBadge = match ($status) {
                                                'pending', 'processing' => 'badge-light-warning',
                                                'shipped' => 'badge-light-info',
                                                'delivered', 'completed' => 'badge-light-success',
                                                'cancelled' => 'badge-light-danger',
                                                default => 'badge-light-secondary',
                                            };
                                        @endphp
                                        <tr>
                                            <td>
                                                <a class="nb-order-no" href="{{ route('orders.show', $order) }}">{{ $order->publicOrderNumber() }}</a>
                                            </td>
                                            <td>
                                                <span class="d-block">{{ $order->user?->name ?? __('Guest') }}</span>
                                                @if ($order->user?->email)
                                                    <small class="text-muted">{{ $order->user->email }}</small>
                                                @endif
                                            </td>
                                            <td><span class="badge {{ $statusBadge }}">{{ ucfirst($status) }}</span></td>
                                            <td>${{ number_format((float) $order->total, 2) }}</td>
                                            <td>{{ optional($order->created_at)->format('M j, Y') }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-muted text-center py-4">{{ __('No orders yet.') }}</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4">
                <div class="card nb-quick-card mb-3">
                    <div class="card-header card-no-border">
                        <h5 class="mb-0">{{ __('Quick actions') }}</h5>
                        <small class="text-muted">{{ __('Jump into common tasks') }}</small>
                    </div>
                    <div class="card-body pt-0">
                        <div class="nb-quick-grid">
                            <a href="{{ route('products.create') }}" class="nb-quick-link">
                                <i class="fa-solid fa-plus"></i>
                                <span>{{ __('Add product') }}</span>
                            </a>
                            <a href="{{ route('pages.create') }}" class="nb-quick-link">
                                <i class="fa-solid fa-file-circle-plus"></i>
                                <span>{{ __('Create page') }}</span>
                            </a>
                            <a href="{{ route('blogs.create') }}" class="nb-quick-link">
                                <i class="fa-solid fa-pen-to-square"></i>
                                <span>{{ __('Write blog') }}</span>
                            </a>
                            <a href="{{ route('settings.branding') }}" class="nb-quick-link">
                                <i class="fa-solid fa-palette"></i>
                                <span>{{ __('Branding') }}</span>
                            </a>
                            <a href="{{ route('enquiries.index') }}" class="nb-quick-link">
                                <i class="fa-solid fa-inbox"></i>
                                <span>{{ __('Inbox') }}</span>
                            </a>
                            <a href="{{ route('settings.smtp') }}" class="nb-quick-link">
                                <i class="fa-solid fa-server"></i>
                                <span>{{ __('SMTP') }}</span>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="card mb-3">
                    <div class="card-header card-no-border d-flex align-items-center justify-content-between">
                        <div>
                            <h5 class="mb-0">{{ __('Latest enquiries') }}</h5>
                            <small class="text-muted">{{ __('Newest contact messages') }}</small>
                        </div>
                        <a href="{{ route('enquiries.index') }}" class="btn btn-sm btn-outline-primary">{{ __('View') }}</a>
                    </div>
                    <div class="card-body pt-0">
                        <ul class="nb-feed list-unstyled mb-0">
                            @forelse ($recentEnquiries ?? [] as $enquiry)
                                <li class="nb-feed-item">
                                    <a href="{{ route('enquiries.show', $enquiry) }}" class="nb-feed-link">
                                        <div class="d-flex justify-content-between gap-2">
                                            <strong>{{ $enquiry->name }}</strong>
                                            <span class="badge {{ $enquiry->status === 'new' ? 'badge-light-info' : 'badge-light-secondary' }}">
                                                {{ ucfirst($enquiry->status) }}
                                            </span>
                                        </div>
                                        <p class="mb-0 text-muted nb-feed-snippet">
                                            {{ \Illuminate\Support\Str::limit($enquiry->subject ?: $enquiry->message, 64) }}
                                        </p>
                                        <small class="text-muted">{{ optional($enquiry->created_at)->diffForHumans() }}</small>
                                    </a>
                                </li>
                            @empty
                                <li class="text-muted py-2">{{ __('No enquiries yet.') }}</li>
                            @endforelse
                        </ul>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header card-no-border d-flex align-items-center justify-content-between">
                        <div>
                            <h5 class="mb-0">{{ __('Recent blogs') }}</h5>
                            <small class="text-muted">{{ __('Latest posts') }}</small>
                        </div>
                        <a href="{{ route('blogs.index') }}" class="btn btn-sm btn-outline-primary">{{ __('View') }}</a>
                    </div>
                    <div class="card-body pt-0">
                        <ul class="nb-feed list-unstyled mb-0">
                            @forelse ($recentBlogs ?? [] as $blog)
                                <li class="nb-feed-item">
                                    <a href="{{ route('blogs.edit', $blog) }}" class="nb-feed-link">
                                        <div class="d-flex justify-content-between gap-2">
                                            <strong>{{ \Illuminate\Support\Str::limit($blog->title, 42) }}</strong>
                                            <span class="badge {{ $blog->is_published ? 'badge-light-success' : 'badge-light-warning' }}">
                                                {{ $blog->is_published ? __('Live') : __('Draft') }}
                                            </span>
                                        </div>
                                        <small class="text-muted">{{ optional($blog->created_at)->format('M j, Y') }}</small>
                                    </a>
                                </li>
                            @empty
                                <li class="text-muted py-2">{{ __('No blog posts yet.') }}</li>
                            @endforelse
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="row widget-grid">
            <div class="col-md-4">
                <div class="card nb-stat-card">
                    <div class="card-body">
                        <span class="nb-stat-label">{{ __('My orders') }}</span>
                        <h3 class="nb-stat-value">{{ number_format((int) ($stats['myOrdersCount'] ?? 0)) }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card nb-stat-card">
                    <div class="card-body">
                        <span class="nb-stat-label">{{ __('Open orders') }}</span>
                        <h3 class="nb-stat-value">{{ number_format((int) ($stats['myPendingOrders'] ?? 0)) }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card nb-stat-card nb-stat-card--accent">
                    <div class="card-body">
                        <span class="nb-stat-label">{{ __('Total spent') }}</span>
                        <h3 class="nb-stat-value">${{ number_format((float) ($stats['mySpend'] ?? 0), 2) }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header card-no-border d-flex align-items-center justify-content-between">
                        <h5 class="mb-0">{{ __('My recent orders') }}</h5>
                        <a href="{{ route('orders.index') }}" class="btn btn-sm btn-primary">{{ __('View all') }}</a>
                    </div>
                    <div class="card-body pt-0">
                        <div class="table-responsive">
                            <table class="table nb-dash-table mb-0">
                                <thead>
                                    <tr>
                                        <th>{{ __('Order') }}</th>
                                        <th>{{ __('Status') }}</th>
                                        <th>{{ __('Total') }}</th>
                                        <th>{{ __('Date') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($recentOrders ?? [] as $order)
                                        <tr>
                                            <td><a class="nb-order-no" href="{{ route('orders.show', $order) }}">{{ $order->publicOrderNumber() }}</a></td>
                                            <td>{{ ucfirst((string) $order->order_status) }}</td>
                                            <td>${{ number_format((float) $order->total, 2) }}</td>
                                            <td>{{ optional($order->created_at)->format('M j, Y') }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-muted text-center py-4">{{ __('No orders yet.') }}</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
