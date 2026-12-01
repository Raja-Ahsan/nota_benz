@extends('layouts.admin.master')
@section('title', __('Branding'))

@section('content')
<div class="container-fluid">
    <div class="edit-profile">
        <form method="POST" action="{{ route('settings.branding.update') }}">
            @csrf
            @method('PUT')

            <div class="d-flex flex-wrap align-items-start justify-content-between gap-3 mb-4">
                <div>
                    <h4 class="mb-1">{{ __('Branding') }}</h4>
                    <p class="text-muted mb-0">{{ __('Website name, tagline, and logos shown across the site.') }}</p>
                </div>
                <button type="submit" class="btn btn-primary">{{ __('Save Branding') }}</button>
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
                    <h5 class="mb-0">{{ __('Branding') }}</h5>
                    <small class="text-muted">{{ __('Website name, tagline, and logos shown across the site.') }}</small>
                </div>
                <div class="card-body">
                    <div class="row custom-input">
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="site_name">{{ __('Website Name') }}</label>
                            <input type="text" name="site_name" id="site_name" class="form-control" value="{{ old('site_name', $settings['site_name'] ?? '') }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="tagline">{{ __('Tagline') }}</label>
                            <input type="text" name="tagline" id="tagline" class="form-control" value="{{ old('tagline', $settings['tagline'] ?? '') }}">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">{{ __('Header Logo') }}</label>
                            @include('screens.admin.pages.partials.media-picker', [
                                'name' => 'header_logo',
                                'value' => old('header_logo', $settings['header_logo'] ?? ''),
                                'mediaType' => 'image',
                                'uploadUrl' => route('settings.media-upload'),
                            ])
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">{{ __('Footer Logo') }}</label>
                            @include('screens.admin.pages.partials.media-picker', [
                                'name' => 'footer_logo',
                                'value' => old('footer_logo', $settings['footer_logo'] ?? ''),
                                'mediaType' => 'image',
                                'uploadUrl' => route('settings.media-upload'),
                            ])
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">{{ __('Favicon') }}</label>
                            @include('screens.admin.pages.partials.media-picker', [
                                'name' => 'favicon',
                                'value' => old('favicon', $settings['favicon'] ?? ''),
                                'mediaType' => 'image',
                                'previewMode' => 'icon',
                                'uploadUrl' => route('settings.media-upload'),
                            ])
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">{{ __('Contact') }}</h5>
                    <small class="text-muted">{{ __('Public contact details used in footer and contact areas.') }}</small>
                </div>
                <div class="card-body">
                    <div class="row custom-input">
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="contact_email">{{ __('Email') }}</label>
                            <input type="email" name="contact_email" id="contact_email" class="form-control" value="{{ old('contact_email', $settings['contact_email'] ?? '') }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="location">{{ __('Location') }}</label>
                            <input type="text" name="location" id="location" class="form-control" value="{{ old('location', $settings['location'] ?? '') }}">
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label" for="copyright">{{ __('Copyright') }}</label>
                            <input type="text" name="copyright" id="copyright" class="form-control" value="{{ old('copyright', $settings['copyright'] ?? '') }}">
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-end">
                <button type="submit" class="btn btn-primary">{{ __('Save Branding') }}</button>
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
        var mediaType = root.getAttribute('data-media-type') || 'image';
        var uploadUrl = root.getAttribute('data-upload-url');

        function setPreview(url) {
            var has = !!url;
            if (previewWrap) previewWrap.classList.toggle('d-none', !has);
            if (emptyWrap) emptyWrap.classList.toggle('d-none', has);
            if (clearBtn) clearBtn.classList.toggle('d-none', !has);
            if (img) img.src = has ? url : '';
        }

        if (changeBtn && fileInput) {
            changeBtn.addEventListener('click', function () { fileInput.click(); });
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
                    headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken() },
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

    document.querySelectorAll('.cms-media-picker').forEach(bindMediaPicker);
})();
</script>
@endpush
