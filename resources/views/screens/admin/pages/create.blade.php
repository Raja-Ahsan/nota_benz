@extends('layouts.admin.master')
@section('title', __('Create Page'))

@section('content')
<div class="container-fluid">
    <div class="edit-profile">
        <form method="POST" action="{{ route('pages.store') }}">
            @csrf

            <div class="d-flex flex-wrap align-items-start justify-content-between gap-3 mb-4">
                <div>
                    <h4 class="mb-1">{{ __('Create Page') }}</h4>
                    <p class="text-muted mb-0">{{ __('Edit page settings, SEO, and each section. Changes save with the page.') }}</p>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('pages.index') }}" class="btn btn-outline-secondary">{{ __('Back') }}</a>
                    <button type="submit" class="btn btn-primary">{{ __('Save Changes') }}</button>
                </div>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">{{ __('Page settings') }}</h5>
                    <small class="text-muted">{{ __('Title, URL, publish status and SEO') }}</small>
                </div>
                <div class="card-body">
                    <div class="row custom-input">
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="page-title">{{ __('Title') }}</label>
                            <input
                                type="text"
                                name="title"
                                id="page-title"
                                class="form-control"
                                value="{{ old('title') }}"
                                placeholder="{{ __('Title') }}"
                                required
                            >
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="page-slug">{{ __('Slug') }}</label>
                            <div class="input-group">
                                <span class="input-group-text">/</span>
                                <input
                                    type="text"
                                    name="slug"
                                    id="page-slug"
                                    class="form-control"
                                    value="{{ old('slug') }}"
                                    placeholder="page-slug"
                                    required
                                    pattern="[a-z0-9]+(?:-[a-z0-9]+)*"
                                >
                            </div>
                            <div class="form-text">{{ __('Public URL:') }} /<span id="page-slug-preview">{{ old('slug', '') }}</span></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="page-template">{{ __('Template') }}</label>
                            <select name="template" id="page-template" class="form-select" required>
                                @foreach ($templates as $key => $label)
                                    <option value="{{ $key }}" @selected(old('template', 'default') === $key)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="page-status">{{ __('Status') }}</label>
                            <select name="status" id="page-status" class="form-select">
                                <option value="draft" @selected(old('status', 'draft') === 'draft')>{{ __('Draft') }}</option>
                                <option value="published" @selected(old('status') === 'published')>{{ __('Published') }}</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">{{ __('SEO') }}</h5>
                    <small class="text-muted">{{ __('Search engine title and description.') }}</small>
                </div>
                <div class="card-body">
                    <div class="row custom-input">
                        <div class="col-12 mb-3">
                            <label class="form-label" for="seo-title">{{ __('Meta title') }}</label>
                            <input
                                type="text"
                                name="seo_title"
                                id="seo-title"
                                class="form-control"
                                value="{{ old('seo_title') }}"
                                placeholder="{{ __('Meta title') }}"
                            >
                            <div class="form-text">{{ __('Browser tab / search result title for this page.') }}</div>
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label" for="seo-description">{{ __('Meta description') }}</label>
                            <textarea
                                name="seo_description"
                                id="seo-description"
                                class="form-control"
                                rows="3"
                                placeholder="{{ __('Short description for search engines.') }}"
                            >{{ old('seo_description') }}</textarea>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="seo-keywords">{{ __('Keywords') }}</label>
                            <input
                                type="text"
                                name="seo_keywords"
                                id="seo-keywords"
                                class="form-control"
                                value="{{ old('seo_keywords') }}"
                                placeholder="{{ __('Keywords') }}"
                            >
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="canonical-url">{{ __('Canonical URL') }}</label>
                            <input
                                type="text"
                                name="canonical_url"
                                id="canonical-url"
                                class="form-control"
                                value="{{ old('canonical_url') }}"
                                placeholder="https://…"
                            >
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('pages.index') }}" class="btn btn-outline-secondary">{{ __('Back') }}</a>
                <button type="submit" class="btn btn-primary">{{ __('Save Changes') }}</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    var title = document.getElementById('page-title');
    var slug = document.getElementById('page-slug');
    var preview = document.getElementById('page-slug-preview');
    if (!title || !slug) return;
    var slugTouched = slug.value !== '';

    function syncPreview() {
        if (preview) preview.textContent = slug.value || '';
    }

    slug.addEventListener('input', function () {
        slugTouched = true;
        syncPreview();
    });

    title.addEventListener('input', function () {
        if (slugTouched) return;
        slug.value = title.value
            .toLowerCase()
            .trim()
            .replace(/[^a-z0-9]+/g, '-')
            .replace(/^-+|-+$/g, '');
        syncPreview();
    });

    syncPreview();
})();
</script>
@endpush
