{{--
  Media picker (image | video): preview + Change / Clear. No path text input.
  Expects: $name, $value, $mediaType ('image'|'video'), optional $previewMode ('default'|'icon')
--}}
@php
    $mediaType = $mediaType ?? 'image';
    $previewMode = $previewMode ?? 'default';
    $isIcon = $previewMode === 'icon';
    $value = trim((string) ($value ?? ''));
    $previewUrl = $value !== '' ? cms_asset($value) : '';
    $accept = $mediaType === 'video'
        ? 'video/mp4,video/webm,video/quicktime,.mp4,.webm,.mov'
        : 'image/jpeg,image/png,image/webp,image/gif,image/avif,.jpg,.jpeg,.png,.webp,.gif,.avif';
    $uid = 'mp-'.md5($name.uniqid((string) mt_rand(), true));
@endphp
<div
    class="cms-media-picker {{ $isIcon ? 'cms-media-picker--icon' : '' }}"
    data-media-type="{{ $mediaType }}"
    data-preview-mode="{{ $previewMode }}"
    data-upload-url="{{ $uploadUrl ?? route('pages.media-upload') }}"
>
    <input type="hidden" class="js-cms-media-value" name="{{ $name }}" value="{{ $value }}">
    <input type="file" class="js-cms-media-file d-none" accept="{{ $accept }}" id="{{ $uid }}">

    @if ($isIcon)
        <div class="cms-media-preview cms-media-preview--icon border rounded bg-dark mb-2 d-flex align-items-center justify-content-center {{ $previewUrl ? '' : 'd-none' }}" style="width: 72px; height: 72px;">
            <img class="js-cms-media-preview-img" style="max-width: 36px; max-height: 36px; width: auto; height: auto; object-fit: contain;" src="{{ $previewUrl }}" alt="">
        </div>
        <div class="cms-media-empty border rounded bg-dark text-muted text-center mb-2 d-flex flex-column align-items-center justify-content-center {{ $previewUrl ? 'd-none' : '' }}" style="width: 72px; height: 72px;">
            <i class="fa-regular fa-image"></i>
        </div>
    @else
        <div class="cms-media-preview border rounded overflow-hidden bg-light mb-2 {{ $previewUrl ? '' : 'd-none' }}" style="max-width: 100%;">
            @if ($mediaType === 'video')
                <video class="js-cms-media-preview-video w-100" style="max-height: 220px; object-fit: cover;" src="{{ $previewUrl }}" muted playsinline controls></video>
            @else
                <img class="js-cms-media-preview-img w-100" style="max-height: 220px; object-fit: cover;" src="{{ $previewUrl }}" alt="">
            @endif
        </div>

        <div class="cms-media-empty border rounded bg-light text-muted text-center py-4 mb-2 {{ $previewUrl ? 'd-none' : '' }}">
            <i class="fa-regular fa-{{ $mediaType === 'video' ? 'file-video' : 'image' }} fa-2x mb-2 d-block"></i>
            <span class="small">{{ $mediaType === 'video' ? __('No video selected') : __('No image selected') }}</span>
        </div>
    @endif

    <div class="d-flex flex-wrap gap-2 align-items-center">
        <button type="button" class="btn btn-danger btn-sm js-cms-media-change">{{ __('Change') }}</button>
        <button type="button" class="btn btn-dark btn-sm js-cms-media-clear {{ $previewUrl ? '' : 'd-none' }}">
            <i class="fa-solid fa-trash me-1"></i>{{ __('Clear') }}
        </button>
        <span class="small text-muted js-cms-media-status"></span>
    </div>
</div>
