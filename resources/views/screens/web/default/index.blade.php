@extends('layouts.web.master')

@section('title', $cmsPage->seo_title ?: $cmsPage->title)

@push('body-class')
inner-site
@endpush

@section('content')
@php
    $sections = $sections ?? [];
    $hero = $sections['hero'] ?? [];
    $body = $sections['body'] ?? [];
    $quoteSec = $sections['quote'] ?? [];
    $ctaSec = $sections['cta'] ?? [];
    $pageTitle = $cmsPage->title ?? '';
@endphp
<main id="default-page-main" class="w-full">
@if (cms_section_enabled($sections, 'hero'))
    {{-- Full-width hero --}}
    <section class="relative isolate min-h-[52svh] w-full overflow-hidden sm:min-h-[60svh] lg:min-h-[68svh]" aria-label="{{ __('Page hero') }}">
        <div class="pointer-events-none absolute inset-0 -z-10">
            <div
                class="absolute inset-0 h-full w-full bg-cover bg-center bg-no-repeat"
                style="background-image: url('{{ cms_asset(cms_text($hero, 'background_image', 'assets/images/slider-img-02.png')) }}');"
                role="presentation"
            ></div>
            <div class="absolute inset-0 bg-gradient-to-r from-black/80 via-black/55 to-black/35" aria-hidden="true"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-black/35"></div>
        </div>

        <div class="relative z-10 flex min-h-[52svh] w-full flex-col justify-center px-5 py-20 sm:min-h-[60svh] sm:px-8 sm:py-24 lg:min-h-[68svh] lg:px-12 lg:py-32">
            <div class="mx-auto w-full max-w-[1400px] space-y-7 pt-14 sm:pt-16 lg:pt-6">
                <div class="flex items-center gap-3">
                    <span class="h-px w-8 shrink-0 bg-primary-color" aria-hidden="true"></span>
                    <p class="text-[15px] italic text-white sm:text-[16px]">
                        <span class="text-secondary manrope-font tracking-[3.6px]">{{ cms_text($hero, 'scene_label', 'NOTaBENZ') }}</span>
                        <span class="text-primary mx-2 manrope-font" aria-hidden="true">·</span>
                        <span class="text-white/65 cormorant-font tracking-[1.02px]">{{ cms_text($hero, 'scene_rest', $pageTitle) }}</span>
                    </p>
                </div>

                <h1 class="syne-font text-[36px] font-extrabold uppercase leading-[1.02] tracking-tight text-white sm:text-[52px] md:text-[68px] md:tracking-[3px] lg:text-[76px]">
                    @if (cms_text($hero, 'heading_line_1') !== '' || cms_text($hero, 'heading_line_2') !== '')
                        <span class="block">{{ cms_text($hero, 'heading_line_1', '') }}</span>
                        @if (cms_text($hero, 'heading_line_2') !== '' || cms_text($hero, 'heading_accent') !== '')
                            <span class="block">
                                {{ cms_text($hero, 'heading_line_2', '') }}
                                @if (cms_text($hero, 'heading_accent') !== '')
                                    <span class="text-primary-color plarfair-font normal-case italic tracking-normal">{{ cms_text($hero, 'heading_accent') }}</span>
                                @endif
                            </span>
                        @endif
                    @else
                        <span class="block">{{ $pageTitle }}</span>
                    @endif
                </h1>

                @if (cms_html($hero, 'paragraph') !== '')
                    <div class="max-w-3xl cormorant-font text-[17px] leading-relaxed text-white/80 sm:text-[20px]">
                        {!! cms_html($hero, 'paragraph') !!}
                    </div>
                @endif

                @if (cms_text($hero, 'cta_primary_label') !== '' || cms_text($hero, 'cta_secondary_label') !== '')
                    <div class="flex flex-col gap-4 pt-2 sm:flex-row sm:flex-wrap sm:items-center sm:gap-5">
                        @if (cms_text($hero, 'cta_primary_label') !== '')
                            <a href="{{ cms_text($hero, 'cta_primary_url', '#default-body') }}" class="btn btn-primary">
                                {{ cms_text($hero, 'cta_primary_label') }}
                            </a>
                        @endif
                        @if (cms_text($hero, 'cta_secondary_label') !== '')
                            <a href="{{ cms_text($hero, 'cta_secondary_url', '#') }}" class="btn secondary-btn border-btn">
                                {{ cms_text($hero, 'cta_secondary_label') }}
                            </a>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </section>
@endif

    {{-- Full-width body --}}
    @if (cms_section_enabled($sections, 'body'))
        @php
            $bodyBg = cms_text($body, 'background_image');
            $featureImage = cms_text($body, 'image');
        @endphp
        <section
            id="default-body"
            class="relative w-full overflow-hidden py-16 sm:py-20 lg:py-28"
            @if ($bodyBg !== '')
                style="background-image: url('{{ cms_asset($bodyBg) }}'); background-size: cover; background-position: center;"
            @endif
        >
            @if ($bodyBg !== '')
                <div class="absolute inset-0 bg-black/70" aria-hidden="true"></div>
            @endif

            <div class="relative mx-auto w-full max-w-[1400px] px-5 sm:px-8 lg:px-12">
                <div class="grid items-start gap-10 lg:grid-cols-12 lg:gap-14">
                    <div class="{{ $featureImage !== '' ? 'lg:col-span-7' : 'lg:col-span-12' }} space-y-6">
                        @if (cms_text($body, 'kicker') !== '')
                            <p class="manrope-font text-[11px] font-bold uppercase tracking-[0.35em] text-primary">
                                {{ cms_text($body, 'kicker') }}
                            </p>
                        @endif

                        @if (cms_text($body, 'heading') !== '' || cms_text($body, 'heading_accent') !== '')
                            <h2 class="syne-font text-[32px] font-extrabold uppercase leading-tight text-white sm:text-[44px] lg:text-[52px]">
                                {{ cms_text($body, 'heading') }}
                                @if (cms_text($body, 'heading_accent') !== '')
                                    <span class="text-primary-color plarfair-font normal-case italic">{{ cms_text($body, 'heading_accent') }}</span>
                                @endif
                            </h2>
                        @endif

                        @if (cms_text($body, 'intro') !== '')
                            <p class="cormorant-font max-w-3xl text-[18px] leading-relaxed text-white/75 sm:text-[20px]">
                                {{ cms_text($body, 'intro') }}
                            </p>
                        @endif

                        @if (cms_html($body, 'content') !== '')
                            <div class="prose prose-invert max-w-none cormorant-font text-[17px] leading-relaxed text-white/80 sm:text-[19px] prose-p:my-4 prose-a:text-primary prose-headings:syne-font prose-headings:uppercase">
                                {!! cms_html($body, 'content') !!}
                            </div>
                        @endif
                    </div>

                    @if ($featureImage !== '')
                        <div class="lg:col-span-5">
                            <div class="overflow-hidden">
                                <img
                                    src="{{ cms_asset($featureImage) }}"
                                    alt=""
                                    class="h-full w-full object-cover"
                                    loading="lazy"
                                >
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </section>
    @endif

    {{-- Quote banner (full width) --}}
    @if (cms_section_enabled($sections, 'quote'))
        <section
            class="relative isolate flex min-h-[42svh] w-full items-center overflow-hidden py-20 sm:min-h-[48svh] sm:py-24"
            aria-label="{{ __('Quote') }}"
        >
            <div class="pointer-events-none absolute inset-0 -z-10">
                <div
                    class="absolute inset-0 h-full w-full bg-cover bg-center bg-no-repeat"
                    style="background-image: url('{{ cms_asset(cms_text($quoteSec, 'background_image', 'assets/images/khan.jpg')) }}');"
                    role="presentation"
                ></div>
                <div class="absolute inset-0 bg-black/65" aria-hidden="true"></div>
            </div>
            <div class="relative mx-auto w-full max-w-[1100px] px-5 text-center sm:px-8">
                <blockquote class="plarfair-font text-[28px] italic leading-snug text-white sm:text-[40px] lg:text-[48px]">
                    “{!! cms_html($quoteSec, 'text', 'Write boldly. Travel lightly. Leave a mark.') !!}”
                </blockquote>
                @if (cms_text($quoteSec, 'attribution') !== '')
                    <p class="mt-6 manrope-font text-[12px] font-bold uppercase tracking-[0.3em] text-primary">
                        {{ cms_text($quoteSec, 'attribution') }}
                    </p>
                @endif
            </div>
        </section>
    @endif

    {{-- CTA (full width) --}}
    @if (cms_section_enabled($sections, 'cta'))
        <section class="w-full border-t border-white/10 py-16 sm:py-20 lg:py-24">
            <div class="mx-auto flex w-full max-w-[1400px] flex-col items-start justify-between gap-8 px-5 sm:px-8 lg:flex-row lg:items-center lg:px-12">
                <div class="max-w-2xl space-y-3">
                    <h2 class="syne-font text-[28px] font-extrabold uppercase text-white sm:text-[36px]">
                        {{ cms_text($ctaSec, 'heading', __('Keep exploring')) }}
                    </h2>
                    @if (cms_html($ctaSec, 'paragraph') !== '')
                        <div class="cormorant-font text-[17px] text-white/70 sm:text-[19px]">
                            {!! cms_html($ctaSec, 'paragraph') !!}
                        </div>
                    @endif
                </div>
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:gap-4">
                    @if (cms_text($ctaSec, 'cta_primary_label') !== '')
                        <a href="{{ cms_text($ctaSec, 'cta_primary_url', '/') }}" class="btn btn-primary">
                            {{ cms_text($ctaSec, 'cta_primary_label') }}
                        </a>
                    @endif
                    @if (cms_text($ctaSec, 'cta_secondary_label') !== '')
                        <a href="{{ cms_text($ctaSec, 'cta_secondary_url', '/hello') }}" class="btn secondary-btn border-btn">
                            {{ cms_text($ctaSec, 'cta_secondary_label') }}
                        </a>
                    @endif
                </div>
            </div>
        </section>
    @endif
</main>
@endsection
