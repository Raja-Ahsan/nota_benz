@extends('layouts.admin.master')
@section('title', __('Edit Page') . ': ' . $page->title)

@include('screens.admin.partials.rich-editor-assets')

@section('content')
<div class="container-fluid">
    <div class="edit-profile">
        <form method="POST" action="{{ route('pages.update', $page) }}">
            @csrf
            @method('PUT')

            <div class="d-flex flex-wrap align-items-start justify-content-between gap-3 mb-4">
                <div>
                    <h4 class="mb-1">{{ __('Edit Page') }}</h4>
                    <p class="text-muted mb-0">{{ __('Edit page settings, SEO, and each section. Changes save with the page.') }}</p>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('pages.index') }}" class="btn btn-outline-secondary">{{ __('Back') }}</a>
                    @if ($page->status === 'published')
                        @php $viewUrl = \App\Support\PageTemplates::publicPath($page); @endphp
                        @if ($viewUrl)
                            <a href="{{ $viewUrl }}" class="btn btn-outline-primary" target="_blank" rel="noopener noreferrer">{{ __('View') }}</a>
                        @endif
                    @endif
                    <button type="submit" class="btn btn-primary">{{ __('Save Changes') }}</button>
                </div>
            </div>

            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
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
                            <input type="text" name="title" id="page-title" class="form-control" value="{{ old('title', $page->title) }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="page-slug">{{ __('Slug') }}</label>
                            @if ($page->is_system)
                                <div class="input-group">
                                    <span class="input-group-text">/</span>
                                    <input type="text" id="page-slug" class="form-control" value="{{ $page->slug }}" disabled>
                                </div>
                                <div class="form-text">{{ __('System pages cannot change slug.') }}</div>
                            @else
                                <div class="input-group">
                                    <span class="input-group-text">/</span>
                                    <input
                                        type="text"
                                        name="slug"
                                        id="page-slug"
                                        class="form-control"
                                        value="{{ old('slug', $page->slug) }}"
                                        required
                                        pattern="[a-z0-9]+(?:-[a-z0-9]+)*"
                                    >
                                </div>
                                <div class="form-text">{{ __('Public URL:') }} /{{ old('slug', $page->slug) }}</div>
                            @endif
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">{{ __('Template') }}</label>
                            <input type="text" class="form-control" value="{{ $templates[$page->template] ?? $page->template }}" disabled>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="page-status">{{ __('Status') }}</label>
                            <select name="status" id="page-status" class="form-select">
                                <option value="draft" @selected(old('status', $page->status) === 'draft')>{{ __('Draft') }}</option>
                                <option value="published" @selected(old('status', $page->status) === 'published')>{{ __('Published') }}</option>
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
                                value="{{ old('seo_title', $page->seo_title) }}"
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
                            >{{ old('seo_description', $page->seo_description) }}</textarea>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="seo-keywords">{{ __('Keywords') }}</label>
                            <input
                                type="text"
                                name="seo_keywords"
                                id="seo-keywords"
                                class="form-control"
                                value="{{ old('seo_keywords', $page->seo_keywords) }}"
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
                                value="{{ old('canonical_url', $page->canonical_url) }}"
                                placeholder="https://…"
                            >
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">{{ __('Sections') }}</h5>
                    <small class="text-muted">{{ __('Template') }}: {{ $templates[$page->template] ?? $page->template }}</small>
                </div>
                <div class="card-body">
                <ul class="nav nav-tabs" role="tablist">
                    @foreach ($page->sections as $i => $section)
                        <li class="nav-item" role="presentation">
                            <button
                                class="nav-link @if ($i === 0) active @endif"
                                id="tab-{{ $section->type }}"
                                data-bs-toggle="tab"
                                data-bs-target="#pane-{{ $section->type }}"
                                type="button"
                                role="tab"
                            >{{ $section->label ?: $section->type }}</button>
                        </li>
                    @endforeach
                </ul>

                <div class="tab-content border border-top-0 p-3">
                    @foreach ($page->sections as $i => $section)
                        @php
                            $fields = \App\Support\SectionSchemas::fieldsFor($section->type, $page->template);
                        @endphp
                        <div class="tab-pane fade @if ($i === 0) show active @endif" id="pane-{{ $section->type }}" role="tabpanel">
                            <input type="hidden" name="sections[{{ $i }}][id]" value="{{ $section->id }}">
                            <input type="hidden" name="sections[{{ $i }}][type]" value="{{ $section->type }}">
                            <input type="hidden" name="sections[{{ $i }}][sort_order]" value="{{ $section->sort_order }}">
                            <input type="hidden" name="sections[{{ $i }}][label]" value="{{ $section->label }}">

                            <div class="form-check mb-3">
                                <input type="hidden" name="sections[{{ $i }}][is_enabled]" value="0">
                                <input
                                    class="form-check-input"
                                    type="checkbox"
                                    name="sections[{{ $i }}][is_enabled]"
                                    id="enabled-{{ $section->type }}"
                                    value="1"
                                    @checked(old("sections.$i.is_enabled", $section->is_enabled))
                                >
                                <label class="form-check-label" for="enabled-{{ $section->type }}">
                                    {{ __('Section enabled on frontend') }}
                                </label>
                            </div>

                            @include('screens.admin.pages.partials.section-fields', [
                                'sectionIndex' => $i,
                                'section' => $section,
                                'fields' => $fields,
                                'pageTemplate' => $page->template,
                            ])
                        </div>
                    @endforeach
                </div>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 mt-4 mb-4 pb-3">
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
    function csrfToken() {
        var meta = document.querySelector('meta[name="csrf-token"]');
        return meta ? meta.getAttribute('content') : '';
    }

    function bindMediaPicker(root) {
        if (!root || root.dataset.bound === '1') return;
        root.dataset.bound = '1';

        var fileInput = root.querySelector('.js-cms-media-file');
        var valueInput = root.querySelector('.js-cms-media-value');
        var changeBtn = root.querySelector('.js-cms-media-change');
        var clearBtn = root.querySelector('.js-cms-media-clear');
        var statusEl = root.querySelector('.js-cms-media-status');
        var previewWrap = root.querySelector('.cms-media-preview');
        var emptyWrap = root.querySelector('.cms-media-empty');
        var img = root.querySelector('.js-cms-media-preview-img');
        var video = root.querySelector('.js-cms-media-preview-video');
        var mediaType = root.getAttribute('data-media-type') || 'image';
        var uploadUrl = root.getAttribute('data-upload-url');

        function setPreview(url) {
            var has = !!url;
            if (previewWrap) previewWrap.classList.toggle('d-none', !has);
            if (emptyWrap) emptyWrap.classList.toggle('d-none', has);
            if (clearBtn) clearBtn.classList.toggle('d-none', !has);
            if (img) img.src = has ? url : '';
            if (video) {
                video.src = has ? url : '';
                if (has) video.load();
            }
        }

        if (changeBtn && fileInput) {
            changeBtn.addEventListener('click', function () {
                fileInput.click();
            });
        }

        if (clearBtn && valueInput) {
            clearBtn.addEventListener('click', function () {
                valueInput.value = '';
                setPreview('');
                if (statusEl) statusEl.textContent = '';
                if (fileInput) fileInput.value = '';
            });
        }

        if (fileInput) {
            fileInput.addEventListener('change', function () {
                var file = fileInput.files && fileInput.files[0];
                if (!file || !uploadUrl) return;

                if (statusEl) statusEl.textContent = @json(__('Uploading…'));
                if (changeBtn) changeBtn.disabled = true;

                var body = new FormData();
                body.append('file', file);
                body.append('type', mediaType);
                body.append('_token', csrfToken());

                fetch(uploadUrl, {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken(),
                    },
                    body: body,
                    credentials: 'same-origin',
                })
                    .then(function (res) {
                        return res.json().then(function (data) {
                            if (!res.ok) {
                                var msg = (data.errors && data.errors.file && data.errors.file[0]) || data.message || @json(__('Upload failed.'));
                                throw new Error(msg);
                            }
                            return data;
                        });
                    })
                    .then(function (data) {
                        var url = data.url || data.stored_url || '';
                        valueInput.value = url;
                        setPreview(url);
                        if (statusEl) statusEl.textContent = @json(__('Uploaded'));
                    })
                    .catch(function (err) {
                        if (statusEl) statusEl.textContent = err.message || @json(__('Upload failed.'));
                    })
                    .finally(function () {
                        if (changeBtn) changeBtn.disabled = false;
                        fileInput.value = '';
                    });
            });
        }
    }

    function bindAllMediaPickers(scope) {
        (scope || document).querySelectorAll('.cms-media-picker').forEach(bindMediaPicker);
    }

    document.querySelectorAll('.js-repeatable').forEach(function (wrap) {
        var template = wrap.querySelector('.js-repeatable-template');
        var addBtn = wrap.querySelector('.js-repeatable-add');
        if (!template || !addBtn) return;

        addBtn.addEventListener('click', function () {
            var sectionIndex = addBtn.getAttribute('data-section-index');
            var key = addBtn.getAttribute('data-key');
            var nextIndex = wrap.querySelectorAll('.js-repeatable-item').length;
            var html = template.innerHTML.replaceAll('__NAME__', 'sections[' + sectionIndex + '][content][' + key + '][' + nextIndex + ']');
            var div = document.createElement('div');
            div.innerHTML = html.trim();
            var node = div.firstElementChild;
            wrap.insertBefore(node, addBtn);
            bindAllMediaPickers(node);
            if (window.NotaRichEditor) {
                window.NotaRichEditor.mountAll(node);
            }
        });

        wrap.addEventListener('click', function (e) {
            var btn = e.target.closest('.js-repeatable-remove');
            if (!btn) return;
            var item = btn.closest('.js-repeatable-item');
            if (item) item.remove();
        });
    });

    bindAllMediaPickers(document);
})();
</script>
@endpush
