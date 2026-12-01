@extends('layouts.web.master')

@section('title', 'Journey')

@push('body-class')
inner-site
@endpush

@section('content')
@php
    $sections = $sections ?? [];
    $hero = $sections['hero'] ?? [];
    $tickerSec = $sections['ticker'] ?? [];
    $mapSec = $sections['map'] ?? [];
    $chaptersSec = $sections['chapters'] ?? [];
    $milestonesSec = $sections['milestones'] ?? [];
    $expectSec = $sections['expect'] ?? [];
    $quoteSec = $sections['quote'] ?? [];
    $ctaSec = $sections['cta'] ?? [];

    $tickerWords = collect(cms_list_or_default($tickerSec, 'words', 'ticker'))->pluck('word')->filter()->values()->all();
    $mapCards = cms_list_or_default($mapSec, 'cards', 'map');
    $chapters = cms_list_or_default($chaptersSec, 'items', 'chapters');
    $milestones = cms_list_or_default($milestonesSec, 'items', 'milestones');
    $expectBullets = cms_list_or_default($expectSec, 'bullets', 'expect');

    $expectImage = cms_text($expectSec, 'image', cms_text($chaptersSec, 'side_image', 'assets/images/nota-a-benz-profile-01.jpg'));
    $expectCaption = cms_text($expectSec, 'caption', cms_text($chaptersSec, 'side_caption', '“Every road walked is a sentence written.” — carry that line with you through the scroll story.'));
@endphp
<main id="journey-main">
@if (cms_section_enabled($sections, 'hero'))
    {{-- Hero --}}
    <section class="relative isolate min-h-[58svh] overflow-hidden sm:min-h-[64svh] lg:min-h-[70svh]" aria-label="{{ __('Journey hero') }}">
        <div class="pointer-events-none absolute inset-0 -z-10">
            <div
                class="absolute inset-0 h-full w-full bg-cover bg-center bg-no-repeat"
                style="background-image: url('{{ cms_asset(cms_text($hero, 'background_image', 'assets/images/slider-img-04.png')) }}');"
                role="presentation"
            ></div>
            <div class="absolute inset-0 bg-gradient-to-r from-black/82 via-black/58 to-black/35" aria-hidden="true"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-black/78 via-transparent to-black/35"></div>
        </div>

        <div class="container relative z-10 flex min-h-[58svh] flex-col justify-center py-20 sm:min-h-[64svh] sm:px-6 sm:py-24 md:py-28 lg:min-h-[70svh] lg:px-8 lg:py-36">
            <div class="max-w-4xl space-y-8 pt-16 sm:pt-20 lg:pt-8">
                <div class="flex items-center gap-3">
                    <span class="h-px w-8 shrink-0 bg-[var(--primary-color)]" aria-hidden="true"></span>
                    <p class="text-[15px] italic text-white sm:text-[16px]">
                        <span class="text-secondary manrope-font tracking-[3.6px]">{{ cms_text($hero, 'scene_label', 'SCENE II') }}</span>
                        <span class="text-white/60 cormorant-font tracking-[1.38px]">{{ cms_text($hero, 'scene_rest', '— The path') }}</span>
                    </p>
                </div>

                <h1 class="syne-font text-[36px] font-extrabold uppercase leading-[1.02] tracking-tight text-white sm:text-[50px] md:text-[64px] lg:text-[72px]">
                    <span class="block">{{ cms_text($hero, 'heading_line_1', 'THE') }}</span>
                    <span class="block">{{ cms_text($hero, 'heading_line_2', 'LONG') }} <span class="text-primary plarfair-font normal-case italic tracking-normal">{{ cms_text($hero, 'heading_accent', 'arc') }}</span><span class="text-white">.</span></span>
                </h1>

                <div class="max-w-2xl space-y-2 font-sans text-[13px] text-white/65 sm:text-lg">
                    <p class="font-medium leading-relaxed cormorant-font text-[17px] text-white/85 sm:text-[20px] sm:tracking-[0.03em]">
                        {!! cms_html($hero, 'paragraph', 'A guided map of how NOTaBENZ moves — from origin to philosophy — and how you can walk beside it.') !!}
                    </p>
                    <p class="manrope-font text-[11px] font-bold uppercase tracking-[0.32em] text-primary sm:text-xs">
                        {{ cms_text($hero, 'sub_line_1', 'Chapters · Field notes · Living archive') }}
                    </p>
                </div>

                <div class="flex flex-col gap-4 pt-2 sm:flex-row sm:flex-wrap sm:items-center sm:gap-5">
                    <a href="{{ cms_text($hero, 'cta_primary_url', '#journey-chapters') }}" class="btn btn-primary">
                        {{ cms_text($hero, 'cta_primary_label', 'Explore chapters') }}
                        <span class="pl-[20px] text-[15px]" aria-hidden="true">↓</span>
                    </a>
                    <a href="{{ cms_text($hero, 'cta_secondary_url', '/#scroll-story') }}" class="btn secondary-btn border-btn">{{ cms_text($hero, 'cta_secondary_label', 'Full scroll story') }}</a>
                </div>
            </div>
        </div>
    </section>
@endif

@if (cms_section_enabled($sections, 'ticker'))
    <section class="home-ticker overflow-hidden bg-secondary py-4 shadow-inner" aria-label="{{ __('Journey tagline scroll') }}">
        <div class="home-ticker-track" role="presentation">
            @foreach (['a', 'b'] as $copy)
                <div
                    class="flex shrink-0 items-center justify-center gap-10 whitespace-nowrap px-2 text-[17px] italic tracking-wide text-white @if ($copy === 'b') select-none @endif cormorant-font tracking-[0.91px] sm:text-[18px]"
                    @if ($copy === 'b') aria-hidden="true" @endif>
                    @foreach ($tickerWords as $i => $word)
                        @if ($i > 0)
                            <span class="text-[26px] leading-none text-primary sm:text-[28px]" aria-hidden="true">•</span>
                        @endif
                        <span>{{ $word }}</span>
                    @endforeach
                </div>
            @endforeach
        </div>
    </section>
@endif

@if (cms_section_enabled($sections, 'map'))
    {{-- How the journey reads --}}
    <section class="border-b border-[color-mix(in_srgb,var(--text-color)_10%,transparent)] bg-white py-12 sm:py-14 md:py-16" aria-labelledby="journey-map-heading">
        <div class="container">
            <div class="mx-auto max-w-2xl text-center">
                <h2 id="journey-map-heading" class="syne-font text-xs font-extrabold uppercase tracking-[0.35em] text-secondary">
                    {{ cms_text($mapSec, 'kicker', 'How this page works') }}
                </h2>
                <p class="mt-3 text-lg leading-snug text-dim-black sm:text-xl md:text-2xl plarfair-font">
                    {{ cms_text($mapSec, 'heading', 'The home page tells the story in motion. Here, the same arc is') }}
                    <em class="text-secondary not-italic">{{ cms_text($mapSec, 'heading_accent', 'indexed and legible') }}</em>
                    {{ cms_text($mapSec, 'heading_suffix', '— built for return visits and deep dives.') }}
                </p>
            </div>
            <ul class="mt-12 grid gap-6 md:grid-cols-3">
                @foreach ($mapCards as $card)
                    <li class="rounded-2xl border border-[color-mix(in_srgb,var(--text-color)_10%,transparent)] bg-[color-mix(in_srgb,var(--secondary-color)_5%,white)] p-6 sm:p-8">
                        <p class="syne-font text-2xl font-extrabold text-primary">{{ $card['number'] ?? '' }}</p>
                        <h3 class="mt-2 syne-font text-sm font-extrabold uppercase tracking-tight text-[var(--text-color)]">{{ $card['title'] ?? '' }}</h3>
                        <p class="mt-3 text-sm leading-relaxed text-[var(--text-color)]/85 cormorant-font sm:text-[15px]">
                            {{ $card['body'] ?? '' }}
                        </p>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>
@endif

@if (cms_section_enabled($sections, 'chapters'))
    {{-- Chapters --}}
    <section id="journey-chapters" class="scroll-mt-24 bg-[color-mix(in_srgb,var(--secondary-color)_6%,white)] py-14 sm:py-16 md:py-20 lg:py-28" aria-labelledby="journey-chapters-heading">
        <div class="container">
            <div class="mb-12 max-w-2xl md:mb-16">
                <p class="manrope-font text-[11px] font-bold uppercase tracking-[0.3em] text-secondary">{{ cms_text($chaptersSec, 'kicker', 'Chapters') }}</p>
                <h2 id="journey-chapters-heading" class="mt-2 syne-font text-2xl font-extrabold uppercase leading-tight tracking-tight text-[var(--text-color)] sm:text-3xl md:text-4xl">
                    {{ cms_text($chaptersSec, 'heading', 'Four beats. One spine.') }}
                </h2>
                <p class="mt-4 text-base leading-relaxed text-[var(--text-color)]/80 cormorant-font sm:text-lg">
                    {!! cms_html($chaptersSec, 'intro', 'Each chapter matches the scroll story on the home page — use this view when you want the narrative without the long scroll.') !!}
                </p>
            </div>

            <ol class="grid gap-8 lg:grid-cols-2 lg:gap-10">
                @foreach ($chapters as $i => $ch)
                    @php $chNum = $ch['number'] ?? ($i + 1); @endphp
                    <li class="group flex flex-col overflow-hidden rounded-2xl border border-[color-mix(in_srgb,var(--text-color)_12%,transparent)] bg-white shadow-sm transition-shadow hover:shadow-xl lg:flex-row">
                        <div class="relative aspect-[16/11] shrink-0 overflow-hidden lg:aspect-auto lg:w-[42%] lg:min-h-[280px]">
                            <img
                                src="{{ cms_asset($ch['image'] ?? null, 'assets/images/slider-img-0'.(($i % 4) + 1).'.png') }}"
                                alt="{{ __('Chapter :num — :title', ['num' => $chNum, 'title' => $ch['title'] ?? '']) }}"
                                class="h-full w-full object-cover transition duration-500 group-hover:scale-[1.03]"
                                loading="{{ $i === 0 ? 'eager' : 'lazy' }}"
                                decoding="async"
                                width="800"
                                height="520"
                            />
                            <div class="absolute left-4 top-4 rounded-full bg-[var(--text-color)]/90 px-3 py-1 manrope-font text-[10px] font-bold uppercase tracking-[0.2em] text-primary">
                                {{ __('Chapter') }} {{ $chNum }}
                            </div>
                        </div>
                        <div class="flex flex-1 flex-col justify-center p-6 sm:p-8 lg:p-10">
                            <h3 class="syne-font text-xl font-extrabold uppercase tracking-tight text-[var(--text-color)] sm:text-2xl">
                                {{ $ch['title'] ?? '' }}
                            </h3>
                            <p class="mt-4 text-base leading-relaxed text-[var(--text-color)]/85 cormorant-font sm:text-[17px]">
                                {{ $ch['summary'] ?? '' }}
                            </p>
                            <a href="{{ cms_text($chaptersSec, 'item_link_url', route('home').'#scroll-story') }}" class="mt-6 inline-flex items-center gap-2 self-start manrope-font text-[11px] font-bold uppercase tracking-[0.18em] text-secondary transition-colors hover:text-primary">
                                {{ cms_text($chaptersSec, 'item_link_label', __('Experience in scroll')) }}<span aria-hidden="true">→</span>
                            </a>
                        </div>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>
@endif

@if (cms_section_enabled($sections, 'milestones'))
    {{-- Timeline strip --}}
    <section class="bg-[var(--text-color)] py-14 text-white sm:py-16 md:py-20" aria-labelledby="journey-timeline-heading">
        <div class="container">
            <div class="max-w-xl">
                <h2 id="journey-timeline-heading" class="syne-font text-xs font-extrabold uppercase tracking-[0.35em] text-primary">{{ cms_text($milestonesSec, 'kicker', 'Milestones') }}</h2>
                <p class="mt-3 text-2xl font-bold leading-tight sm:text-3xl plarfair-font">
                    {{ cms_text($milestonesSec, 'heading', 'Rhythm of the work') }}
                </p>
                @php $milestonesIntro = cms_text($milestonesSec, 'intro', 'Not a calendar of hype — a sequence of commitments that keep the journey honest.'); @endphp
                @if ($milestonesIntro !== '')
                    <p class="mt-4 text-sm leading-relaxed text-white/75 cormorant-font sm:text-base">
                        {{ $milestonesIntro }}
                    </p>
                @endif
            </div>
            <ol class="relative mx-auto mt-12 max-w-3xl border-l-2 border-primary/35 pl-8 sm:pl-10">
                @foreach ($milestones as $idx => $row)
                    <li class="relative pb-10 last:pb-0">
                        <span class="absolute -left-[21px] top-1.5 flex h-3 w-3 -translate-x-1/2 rounded-full border-2 border-[var(--text-color)] bg-primary sm:-left-[25px]" aria-hidden="true"></span>
                        <p class="manrope-font text-[10px] font-bold uppercase tracking-[0.28em] text-primary/90">{{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}</p>
                        <h3 class="mt-1 syne-font text-lg font-extrabold uppercase tracking-tight">{{ $row['title'] ?? '' }}</h3>
                        <p class="mt-2 max-w-prose text-sm leading-relaxed text-white/78 cormorant-font sm:text-[15px]">{{ $row['body'] ?? '' }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>
@endif

@if (cms_section_enabled($sections, 'expect'))
    {{-- Split: what to expect + CTA list --}}
    <section class="bg-white py-14 sm:py-16 md:py-20 lg:py-28" aria-labelledby="journey-expect-heading">
        <div class="container">
            <div class="grid items-start gap-12 lg:grid-cols-2 lg:gap-16">
                <div class="relative overflow-hidden rounded-2xl border border-[color-mix(in_srgb,var(--text-color)_10%,transparent)] shadow-xl">
                    <img
                        src="{{ cms_asset($expectImage) }}"
                        alt="{{ __('Atmospheric scene from the NOTaBENZ journey') }}"
                        class="aspect-[4/3] w-full object-cover sm:aspect-[5/4] lg:min-h-[420px]"
                        loading="lazy"
                        decoding="async"
                        width="1200"
                        height="900"
                    />
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent" aria-hidden="true"></div>
                    <p class="absolute bottom-6 left-6 right-6 text-sm italic leading-relaxed text-white/95 cormorant-font sm:text-base">
                        {{ $expectCaption }}
                    </p>
                </div>
                <div>
                    <h2 id="journey-expect-heading" class="syne-font text-xs font-extrabold uppercase tracking-[0.35em] text-secondary">{{ cms_text($expectSec, 'kicker', 'What you will find') }}</h2>
                    <p class="mt-3 text-3xl font-bold leading-tight text-[var(--text-color)] sm:text-4xl plarfair-font">
                        {{ cms_text($expectSec, 'heading', 'Along the route') }}
                    </p>
                    <ul class="mt-8 space-y-5">
                        @foreach ($expectBullets as $item)
                            <li class="flex gap-4">
                                <span class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-primary" aria-hidden="true"></span>
                                <span class="text-base leading-relaxed text-[var(--text-color)]/88 cormorant-font sm:text-[17px]">{{ $item['text'] ?? '' }}</span>
                            </li>
                        @endforeach
                    </ul>
                    <div class="mt-10 flex flex-col gap-4 sm:flex-row sm:flex-wrap">
                        @if (cms_text($expectSec, 'cta_primary_label') !== '')
                            <a href="{{ cms_text($expectSec, 'cta_primary_url', '/identity') }}" class="btn btn-primary">
                                {{ cms_text($expectSec, 'cta_primary_label', 'Meet the studio') }}
                                <span class="pl-[20px] text-[15px]" aria-hidden="true">→</span>
                            </a>
                        @endif
                        @if (cms_text($expectSec, 'cta_secondary_label') !== '')
                            <a href="{{ cms_text($expectSec, 'cta_secondary_url', 'mailto:info@notabenz.com') }}" class="inline-flex items-center justify-center border border-[color-mix(in_srgb,var(--text-color)_25%,transparent)] px-8 py-[14px] text-center text-[10px] font-bold uppercase tracking-[0.18em] text-[var(--text-color)] transition-colors hover:border-secondary hover:text-secondary manrope-font sm:text-[11px]">
                                {{ cms_text($expectSec, 'cta_secondary_label', 'Pitch a collaboration') }}
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
@endif

@if (cms_section_enabled($sections, 'quote'))
    @php
        $quoteBg = cms_asset(cms_text($quoteSec, 'background_image', 'assets/images/khan.jpg'));
    @endphp
    <section class="quote-banner" aria-label="{{ __('Journey quote') }}" style="--quote-banner-bg: url('{{ $quoteBg }}');">
        <div class="quote-banner__inner">
            <blockquote class="quote-banner__quote">
                <div class="quote-banner__text">{!! cms_html($quoteSec, 'text', 'Travel was never tourism. It was research. Evidence-gathering. A study in how different people hold the same desire to be fully alive.') !!}</div>
                <p class="quote-banner__attribution tracking-[2.98px]">{{ cms_text($quoteSec, 'attribution', '— NOTaBENZ') }}</p>
            </blockquote>
        </div>
    </section>
@endif

@if (cms_section_enabled($sections, 'cta'))
    {{-- Closing CTA --}}
    <section class="border-t border-[color-mix(in_srgb,var(--text-color)_10%,transparent)] bg-[color-mix(in_srgb,var(--secondary-color)_8%,white)] py-14 sm:py-16 md:py-20" aria-labelledby="journey-cta-heading">
        <div class="container">
            <div class="relative overflow-hidden rounded-2xl border border-[color-mix(in_srgb,var(--text-color)_10%,transparent)] bg-white px-6 py-10 shadow-lg sm:px-10 sm:py-12 md:flex md:items-center md:justify-between md:gap-10 md:py-14 lg:px-14">
                <div class="pointer-events-none absolute -right-16 -top-16 h-48 w-48 rounded-full bg-primary/10 blur-3xl" aria-hidden="true"></div>
                <div class="relative max-w-xl space-y-3">
                    <h2 id="journey-cta-heading" class="syne-font text-2xl font-extrabold uppercase leading-tight tracking-tight text-[var(--text-color)] sm:text-3xl">
                        {{ cms_text($ctaSec, 'heading', 'Continue the motion') }}
                    </h2>
                    <p class="text-base text-dim-black cormorant-font sm:text-lg">
                        {!! cms_html($ctaSec, 'paragraph', 'Re-enter the scroll story on the home page, or step into the About page for mission, values, and FAQ.') !!}
                    </p>
                </div>
                <div class="relative mt-8 flex shrink-0 flex-col gap-4 sm:flex-row md:mt-0">
                    @if (cms_text($ctaSec, 'cta_primary_label') !== '')
                        <a href="{{ cms_text($ctaSec, 'cta_primary_url', route('home').'#scroll-story') }}" class="btn btn-primary">
                            {{ cms_text($ctaSec, 'cta_primary_label', 'Enter the journey') }}
                            <span class="pl-[20px] text-[15px]" aria-hidden="true">→</span>
                        </a>
                    @endif
                    @if (cms_text($ctaSec, 'cta_secondary_label') !== '')
                        <a href="{{ cms_text($ctaSec, 'cta_secondary_url', '/artifacts') }}" class="inline-flex items-center justify-center border border-[color-mix(in_srgb,var(--text-color)_25%,transparent)] px-8 py-[14px] text-center text-[10px] font-bold uppercase tracking-[0.18em] text-[var(--text-color)] transition-colors hover:border-secondary hover:text-secondary manrope-font sm:text-[11px]">
                            {{ cms_text($ctaSec, 'cta_secondary_label') }}
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endif
</main>
@endsection
