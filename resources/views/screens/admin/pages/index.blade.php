@extends('layouts.admin.master')
@section('title', __('Pages'))

@section('content')
<div class="container-fluid user-list-wrapper">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header card-no-border d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <div>
                        <h5 class="mb-0">{{ __('Pages') }}</h5>
                        <small class="text-muted">{{ __('Manage website pages, templates, sections, and SEO.') }}</small>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge badge-light-primary">{{ $pages->count() }} {{ __('pages') }}</span>
                        <a href="{{ route('pages.create') }}" class="btn btn-primary btn-sm">{{ __('Create Page') }}</a>
                    </div>
                </div>
                <div class="card-body pt-0 px-0">
                    @if (session('success'))
                        <div class="alert alert-success mx-3">{{ session('success') }}</div>
                    @endif
                    <div class="list-product user-list-table">
                        <div class="table-responsive custom-scrollbar">
                            <table class="table" id="pages-table">
                                <thead>
                                    <tr>
                                        <th><span class="c-o-light f-w-600">{{ __('Title') }}</span></th>
                                        <th><span class="c-o-light f-w-600">{{ __('Slug') }}</span></th>
                                        <th><span class="c-o-light f-w-600">{{ __('Template') }}</span></th>
                                        <th><span class="c-o-light f-w-600">{{ __('Sections') }}</span></th>
                                        <th><span class="c-o-light f-w-600">{{ __('Status') }}</span></th>
                                        <th><span class="c-o-light f-w-600">{{ __('Actions') }}</span></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($pages as $page)
                                        @php
                                            $publicUrl = \App\Support\PageTemplates::publicPath($page);
                                        @endphp
                                        <tr class="product-removes inbox-data">
                                            <td>
                                                {{ $page->title }}
                                                @if ($page->is_system)
                                                    <span class="badge badge-light-secondary ms-1">{{ __('System') }}</span>
                                                @endif
                                            </td>
                                            <td><code class="text-reset">{{ $page->is_system && $page->slug === 'home' ? '/' : '/'.$page->slug }}</code></td>
                                            <td>{{ $templates[$page->template] ?? $page->template }}</td>
                                            <td>{{ $page->sections_count }}</td>
                                            <td>
                                                <span class="badge {{ $page->status === 'published' ? 'badge-light-success' : 'badge-light-warning' }}">
                                                    {{ strtoupper($page->status) }}
                                                </span>
                                            </td>
                                            <td>
                                                <div class="common-align gap-2 justify-content-start">
                                                    <a class="square-white" href="{{ route('pages.edit', $page) }}" title="{{ __('Edit') }}">
                                                        <span><i class="fa-solid fa-pen"></i></span>
                                                    </a>
                                                    @if ($publicUrl && $page->status === 'published')
                                                        <a class="square-white" href="{{ $publicUrl }}" target="_blank" rel="noopener noreferrer" title="{{ __('View') }}">
                                                            <span><i class="fa-solid fa-eye"></i></span>
                                                        </a>
                                                    @endif
                                                    @unless ($page->is_system)
                                                        <form method="POST" action="{{ route('pages.destroy', $page) }}" class="d-inline" onsubmit="return confirm(@json(__('Delete this page?')));">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="square-white border-0 bg-transparent p-0" title="{{ __('Delete') }}">
                                                                <span><i class="fa-solid fa-trash text-danger"></i></span>
                                                            </button>
                                                        </form>
                                                    @endunless
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        var $t = $('#pages-table');
        if ($t.length && $t.find('tbody tr').length && !$.fn.DataTable.isDataTable($t)) {
            $t.DataTable({
                order: [[0, 'asc']],
                columnDefs: [{ orderable: false, targets: 5 }],
                language: {
                    emptyTable: @json(__('No pages found. Create a page or run PageContentSeeder.')),
                },
            });
        }
    })();
</script>
@endpush
