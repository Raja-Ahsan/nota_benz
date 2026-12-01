@extends('layouts.web.master')

@section('title', 'Carpe Diem')
@push('body-class')
inner-site
@endpush
@section('content')
@php
    $sections = $sections ?? [];
    $hero = $sections['hero'] ?? [];
    $animated = $sections['animated_slider'] ?? [];
    $parallax = $sections['parallax'] ?? [];
    $scenes = $sections['scenes'] ?? [];
    $triple = $sections['triple_slider'] ?? [];
    $gallerySec = $sections['gallery'] ?? [];

    $animatedImages = collect(cms_list_or_default($animated, 'images', 'animated_slider'))
        ->pluck('src')->filter()->values()->all();
    $tripleImages = collect(cms_list_or_default($triple, 'images', 'triple_slider'))
        ->map(function ($row) {
            $src = is_array($row) ? ($row['src'] ?? '') : '';
            // Legacy seeded path → canonical assets path
            if (is_string($src) && str_starts_with($src, 'images/carpediem/')) {
                $src = 'assets/images/carpedeim/'.substr($src, strlen('images/carpediem/'));
            }

            return $src;
        })
        ->filter()->values()->all();
    $galleryImages = collect(cms_list_or_default($gallerySec, 'images', 'gallery'))
        ->pluck('src')->filter()->values()->all();
@endphp
@if (cms_section_enabled($sections, 'hero'))
<section class="carpe-diem-banner relative">
    <video
        autoplay
        muted
        loop
        playsinline
        poster="{{ cms_asset(cms_text($hero, 'background_image', 'assets/images/video-01-frame.avif')) }}">
        <source src="{{ cms_asset(cms_text($hero, 'background_video', 'assets/images/video-01.mp4')) }}" type="video/mp4">
    </video>
    <div class="carpe-diem-banner-content text-center absolute top-1/2 left-1/2 w-[calc(100%-2rem)] max-w-3xl -translate-x-1/2 -translate-y-1/2 px-2 sm:w-auto sm:px-0">
        <h1 class="inner-banner-hd">{{ cms_text($hero, 'heading_line_1', 'Carpe Diem') }}</h1>
        <p class="font-medium leading-relaxed cormorant-font text-[17px] text-white/80 sm:text-[20px] sm:tracking-[0.03em]">
            {!! cms_html($hero, 'paragraph', 'The desire to Seize a Moment. The moment. Pictures, Portraits, Images to grasp a glance, to hold an instant, grabbing a moment to catch and make Time stand still.') !!}
        </p>
    </div>
</section>
@endif
@if (cms_section_enabled($sections, 'animated_slider'))
<section class="animated-slider-sec py-[100px]">
    <div class="container-fluid">
        <div class="swiper animated-slider">
            <div class="swiper-wrapper">
                @foreach ($animatedImages as $src)
                <div class="swiper-slide">
                    <img src="{{ cms_asset($src) }}" alt="" loading="lazy" />
                </div>
                @endforeach
            </div>
            <div class="swiper-pagination"></div>
        </div>
    </div>
</section>
@endif
@if (cms_section_enabled($sections, 'parallax'))
<section class="parallax-reveal-section relative bg-white pb-10 md:pb-[100px]" aria-label="{{ __('Featured image') }}">
    <div class="parallax-reveal-scroll relative w-full max-md:min-h-0 md:min-h-[165vh]">
        <div class="parallax-reveal-sticky flex w-full items-center justify-center overflow-hidden max-md:static max-md:min-h-0 max-md:py-4 md:sticky md:top-0 md:h-screen md:min-h-0 md:py-0">
            <div
                class="js-parallax-reveal-frame mx-auto max-w-none overflow-hidden bg-neutral-100 shadow-sm ring-1 ring-black/5 max-md:w-full max-md:rounded-xl md:rounded-3xl"
                style="width: 82%; border-radius: 1.5rem;">
                <img
                    class="parallax-reveal-img block aspect-[4/3] w-full object-cover sm:aspect-[16/10] md:aspect-[21/9]"
                    src="{{ cms_asset(cms_text($parallax, 'image', 'assets/images/carpedeim/banner-01.avif')) }}"
                    alt=""
                    loading="lazy"
                    width="1600"
                    height="900">
            </div>
        </div>
    </div>
</section>
@endif
@if (cms_section_enabled($sections, 'scenes'))
<section
    class="scenes-sec mb-[100px]"
    style="background-image: url('{{ cms_asset(cms_text($scenes, 'background_image', 'assets/images/carpedeim/banner-02.avif')) }}');"
>
    <div class="container">
        <h2 class="mt-3 syne-font text-2xl font-extrabold uppercase leading-tight tracking-tight text-dim-black sm:text-3xl md:text-4xl text-center">{{ cms_text($scenes, 'heading', 'SCENES AND COMPOSITIONS') }}</h2>
    </div>
</section>
@endif
@if (cms_section_enabled($sections, 'triple_slider'))
<section class="carpe-triple-slider-sec pb-[100px] relative w-full overflow-hidden bg-white">
    <div class="swiper cd-triple-swiper">
        <div class="swiper-wrapper">
            @foreach ($tripleImages as $src)
            <div class="swiper-slide">
                <img
                    class="cd-triple-swiper-img"
                    src="{{ cms_asset($src) }}"
                    alt=""
                    loading="lazy"
                    width="800"
                    height="500">
            </div>
            @endforeach
        </div>
    </div>
    <button type="button" class="cd-triple-swiper-nav cd-triple-swiper-nav--prev swiper-button-prev" aria-label="{{ __('Previous slide') }}">

    </button>
    <button type="button" class="cd-triple-swiper-nav cd-triple-swiper-nav--next swiper-button-next" aria-label="{{ __('Next slide') }}">

    </button>
</section>
@endif
@if (cms_section_enabled($sections, 'gallery'))
<section
    class="scenes-sec mi-camino-sec mb-[100px]"
    style="background-image: url('{{ cms_asset(cms_text($gallerySec, 'background_image', 'assets/images/carpedeim/banner-03.avif')) }}');"
>
    <div class="container">
        <h2 class="mt-3 syne-font text-2xl font-extrabold uppercase leading-tight tracking-tight text-dim-black sm:text-3xl md:text-4xl text-center">{{ cms_text($gallerySec, 'heading', 'MI CAMINO') }}</h2>
    </div>
</section>
<section class="gallery-sec">
    <div class="container">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach ($galleryImages as $src)
            <div class="gallery-img-wrapper">
                <img src="{{ cms_asset($src) }}" alt="" loading="lazy">
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif
@endsection
