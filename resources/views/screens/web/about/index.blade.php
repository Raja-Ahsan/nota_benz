@extends('layouts.web.master')

@section('title', 'Identity')

@push('body-class')
inner-site
@endpush

@section('content')
@php
    $sections = $sections ?? [];
    $hero = $sections['hero'] ?? [];
    $tickerSec = $sections['ticker'] ?? [];
    $glance = $sections['glance'] ?? [];
    $storySec = $sections['story'] ?? [];
    $pillarsSec = $sections['pillars'] ?? [];
    $milestonesSec = $sections['milestones'] ?? [];
    $quoteSec = $sections['quote'] ?? [];
    $faqSec = $sections['faq'] ?? [];
    $ctaSec = $sections['cta'] ?? [];
    $pillarItems = cms_list_or_default($pillarsSec, 'items', 'pillars');
    $milestoneItems = cms_list_or_default($milestonesSec, 'items', 'milestones');
    $faqItems = cms_list_or_default($faqSec, 'items', 'faq');
@endphp
<main id="about-main">
@if (cms_section_enabled($sections, 'hero'))
    {{-- Hero --}}
    <section class="relative isolate min-h-[58svh] overflow-hidden sm:min-h-[64svh] lg:min-h-[70svh]" aria-label="{{ __('About hero') }}">
        <div class="pointer-events-none absolute inset-0 -z-10">
            <div
                class="absolute inset-0 h-full w-full bg-cover bg-center bg-no-repeat"
                style="background-image: url('{{ cms_asset(cms_text($hero, 'background_image', 'assets/images/slider-img-02.png')) }}');"
                role="presentation"
            ></div>
            <div class="absolute inset-0 bg-gradient-to-r from-black/80 via-black/60 to-black/40" aria-hidden="true"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-transparent to-black/40"></div>
        </div>

        <div class="container relative z-10 flex min-h-[58svh] flex-col justify-center py-20 sm:min-h-[64svh] sm:px-6 sm:py-24 md:py-28 lg:min-h-[70svh] lg:px-8 lg:py-36">
            <div class="max-w-4xl space-y-8 pt-16 sm:pt-20 lg:pt-8">
                <div class="flex items-center gap-3">
                    <span class="h-px w-8 shrink-0 bg-primary-color" aria-hidden="true"></span>
                    <p class="text-[15px] italic text-white sm:text-[16px]">
                        <span class="text-secondary manrope-font tracking-[3.6px]">{{ cms_text($hero, 'scene_label', 'NOTaBENZ') }}</span>
                        <span class="text-primary mx-2 manrope-font" aria-hidden="true">·</span>
                        <span class="text-white/65 cormorant-font tracking-[1.02px]">{{ cms_text($hero, 'scene_rest', 'Studio & story') }}</span>
                    </p>
                </div>

                <h1 class="syne-font text-[38px] font-extrabold uppercase leading-[1.02] tracking-tight text-white sm:text-[52px] md:text-[68px] md:tracking-[3px] lg:text-[76px]">
                    <span class="block">{{ cms_text($hero, 'heading_line_1', 'Where words') }}</span>
                    <span class="block">{{ cms_text($hero, 'heading_line_2', 'meet') }} <span class="text-primary-color plarfair-font normal-case italic tracking-normal md:tracking-normal">{{ cms_text($hero, 'heading_accent', 'wonder') }}</span><span class="text-white">.</span></span>
                </h1>

                <div class="max-w-2xl space-y-2 font-sans text-[13px] text-white/60 sm:text-lg">
                    <p class="font-medium leading-relaxed cormorant-font text-[17px] text-white/80 sm:text-[20px] sm:tracking-[0.03em]">
                        {!! cms_html($hero, 'paragraph', 'The creative imprint of Mercedes A. Villamán — writing, travel, and visual work in one continuous voice.') !!}
                    </p>
                    <p class="manrope-font text-[11px] font-bold uppercase tracking-[0.35em] text-primary sm:text-xs">
                        {{ cms_text($hero, 'sub_line_1', 'Purpose-led narrative · Field-tested craft · Editorial calm') }}
                    </p>
                </div>

                <div class="flex flex-col gap-4 pt-2 sm:flex-row sm:flex-wrap sm:items-center sm:gap-5">
                    <a href="{{ cms_text($hero, 'cta_primary_url', '#about-story') }}" class="btn btn-primary">
                        {{ cms_text($hero, 'cta_primary_label', 'Read our story') }}
                        <span class="pl-[20px] text-[15px]" aria-hidden="true">↓</span>
                    </a>
                    <a href="{{ cms_text($hero, 'cta_secondary_url', 'mailto:info@notabenz.com') }}" class="btn secondary-btn border-btn">{{ cms_text($hero, 'cta_secondary_label', 'Work with us') }}</a>
                </div>
            </div>
        </div>
    </section>
@endif

@if (cms_section_enabled($sections, 'ticker'))
    @php
        $tickerWordsFromCms = collect(cms_list($tickerSec, 'words'))->pluck('word')->filter()->values()->all();
        $tickerWords = $tickerWordsFromCms !== [] ? $tickerWordsFromCms : [
            __('Authenticity'),
            __('Curiosity'),
            __('Craft'),
            __('Motion'),
            __('Memory'),
            __('Borderlands'),
            __('Voice'),
            __('Stillness'),
            __('Authenticity'),
            __('Curiosity'),
            __('Craft'),
            __('Motion'),
            __('Memory'),
            __('Borderlands'),
            __('Voice'),
            __('Stillness'),
        ];
    @endphp
    <section class="home-ticker overflow-hidden bg-secondary py-4 shadow-inner" aria-label="{{ __('Values scroll') }}">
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

@if (cms_section_enabled($sections, 'glance'))
    {{-- At a glance --}}
    @php
        $glanceCards = cms_list_or_default($glance, 'cards', 'glance');
        $glanceIntro = cms_text($glance, 'intro', 'A single perspective across language, journey, and image — built for readers who stay.');
    @endphp
    <section class="border-b border-[color-mix(in_srgb,var(--text-color)_10%,transparent)] bg-white py-12 sm:py-14" aria-labelledby="about-glance-heading">
        <div class="container">
            <div class="mx-auto max-w-2xl text-center">
                <h2 id="about-glance-heading" class="syne-font text-xs font-extrabold uppercase tracking-[0.35em] text-secondary">
                    {{ cms_text($glance, 'heading', 'At a glance') }}
                </h2>
                @if ($glanceIntro !== '')
                    <p class="mt-3 text-lg leading-snug text-dim-black sm:text-xl md:text-2xl plarfair-font">
                        {{ $glanceIntro }}
                    </p>
                @endif
            </div>
            <ul class="mt-12 grid gap-6 sm:grid-cols-3">
                @foreach ($glanceCards as $card)
                    <li class="rounded-2xl border border-dim-black/10 bg-secondary/5 px-6 py-8 text-center transition-shadow hover:shadow-lg hover:shadow-secondary/25">
                        <p class="syne-font text-3xl font-extrabold tabular-nums text-dim-black sm:text-4xl">{{ $card['number'] ?? '' }}</p>
                        <p class="mt-2 manrope-font text-[11px] font-bold uppercase tracking-[0.2em] text-secondary">{{ $card['title'] ?? '' }}</p>
                        <p class="mt-3 text-sm leading-relaxed text-dim-black/85 cormorant-font sm:text-base">{{ $card['body'] ?? '' }}</p>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>
@endif

    {{-- Mission & vision --}}
    <section class="bg-[color-mix(in_srgb,var(--secondary-color)_6%,white)] py-14 sm:py-16 md:py-20 lg:py-28" aria-labelledby="about-mission-heading">
        <div class="container">
            <div class="mx-auto mb-12 max-w-2xl md:mb-16 md:text-center">
                <p class="flex flex-wrap items-center gap-3 md:justify-center">
                    <span class="hidden h-px w-10 bg-primary sm:inline-block md:hidden" aria-hidden="true"></span>
                    <span class="manrope-font text-[11px] font-bold uppercase tracking-[0.35em] text-secondary">Direction</span>
                </p>
                <h2 id="about-mission-heading" class="mt-3 syne-font text-2xl font-extrabold uppercase leading-tight tracking-tight text-dim-black sm:text-3xl md:text-4xl">
                    Mission & vision    
                </h2>
                <p class="mt-4 text-base leading-relaxed text-dim-black/80 cormorant-font sm:text-lg">
                    Clear intent keeps the work honest — for collaborators, readers, and every new border crossed.
                </p>
            </div>
            <div class="grid gap-8 lg:grid-cols-2 lg:gap-10">
                <article class="relative overflow-hidden rounded-2xl border border-dim-black/12 bg-white p-8 shadow-sm sm:p-10 lg:p-12">
                    <div class="absolute right-0 top-0 h-32 w-32 translate-x-1/3 -translate-y-1/3 rounded-full bg-primary/15 blur-3xl" aria-hidden="true"></div>
                    <p class="manrope-font text-[10px] font-bold uppercase tracking-[0.3em] text-primary">Mission</p>
                    <h3 class="mt-4 syne-font text-xl font-extrabold uppercase tracking-tight text-dim-black sm:text-2xl">
                        Connect through honest language
                    </h3>
                    <p class="mt-4 text-base leading-[1.75] text-dim-black/88 cormorant-font sm:text-[17px]">
                        NOTaBENZ exists to bring readers into contact with place, feeling, and precision — where travel is treated as research, not tourism, and art carries the same urgency as the sentence.
                    </p>
                </article>
                <article class="relative overflow-hidden rounded-2xl border border-dim-black/12 bg-white p-8 shadow-sm sm:p-10 lg:p-12">
                    <div class="absolute left-0 bottom-0 h-36 w-36 -translate-x-1/3 translate-y-1/3 rounded-full bg-secondary/20 blur-3xl" aria-hidden="true"></div>
                    <p class="manrope-font text-[10px] font-bold uppercase tracking-[0.3em] text-primary">Vision</p>
                    <h3 class="mt-4 syne-font text-xl font-extrabold uppercase tracking-tight text-dim-black sm:text-2xl">
                        Stories that carry weight
                    </h3>
                    <p class="mt-4 text-base leading-[1.75] text-dim-black/88 cormorant-font sm:text-[17px]">
                        A future where personal narrative holds the same gravity as the headline — where identity is explored with courage, slowness, and craft, and audiences expect depth as the default.
                    </p>
                </article>
            </div>
        </div>
    </section>

@if (cms_section_enabled($sections, 'story'))
    {{-- Story + image --}}
    <section id="about-story" class="scroll-mt-24 bg-white py-14 sm:py-16 md:py-20 lg:py-28" aria-labelledby="about-story-heading">
        <div class="container">
            <div class="grid items-center gap-12 lg:grid-cols-2 lg:gap-16">
                <div class="relative order-2 lg:order-1">
                    <div class="aspect-[4/5] overflow-hidden rounded-2xl border border-dim-black/10 shadow-xl shadow-black/10 sm:aspect-[3/4]">
                        <!-- <img
                            src="{{ asset('assets/images/stories-img-01.png') }}"
                            alt="{{ __('Portrait and creative work collage for NOTaBENZ story section') }}"
                            class="h-full w-full object-cover"
                            width="800"
                            height="1000"
                            loading="lazy"
                            decoding="async"
                        /> -->
                        <img
                            src="{{ cms_asset(cms_text($storySec, 'image', 'assets/images/client-gif.gif')) }}"
                            alt="{{ __('Portrait and creative work collage for NOTaBENZ story section') }}"
                            class="h-full w-full object-cover"
                            width="800"
                            height="1000"
                            loading="lazy"
                            decoding="async"
                        />
                    </div>
                        <div class="absolute -bottom-4 -right-2 max-w-[220px] rounded-xl border border-white/20 bg-dim-black px-5 py-4 text-white shadow-lg sm:-bottom-6 sm:-right-4 sm:max-w-[260px] sm:px-6 sm:py-5">
                        <p class="manrope-font text-[9px] font-bold uppercase tracking-[0.28em] text-primary">{{ cms_text($storySec, 'founder_label', 'Founder') }}</p>
                        <p class="mt-1 syne-font text-base font-extrabold uppercase leading-tight sm:text-lg">{{ cms_text($storySec, 'founder_name', 'Mercedes A. Villamán') }}</p>
                        <p class="mt-2 text-xs leading-relaxed text-white/75 cormorant-font sm:text-sm">{{ cms_text($storySec, 'founder_role', 'Writer · Traveler · Artist') }}</p>
                    </div>
                </div>
                <div class="order-1 space-y-6 lg:order-2">
                    <p class="manrope-font text-[11px] font-bold uppercase tracking-[0.28em] text-secondary">
                        <span class="inline-flex items-center gap-2">
                            <span class="h-px w-8 bg-primary" aria-hidden="true"></span>
                            {{ cms_text($storySec, 'kicker', 'Our story') }}
                        </span>
                    </p>
                    <h2 id="about-story-heading" class="text-3xl font-bold leading-[1.12] text-dim-black sm:text-4xl md:text-[2.75rem] plarfair-font">
                        {{ cms_text($storySec, 'heading', 'Dominican roots.') }}
                        <em class="block font-normal italic text-secondary sm:mt-1">{{ cms_text($storySec, 'heading_accent', 'A world-wandering creative practice.') }}</em>
                    </h2>
                    <div class="space-y-4 text-base leading-[1.8] text-dim-black/90 cormorant-font sm:text-[17px]">
                        {!! cms_html($storySec, 'body', '<p>NOTaBENZ is not a billboard — it is a record. It began as a need to weave language, geography, and image into something readers could feel beneath the skin.</p><p>Informed by Dominican heritage and sharpened across continents, the work treats every journey as material: overheard rhythms, imperfect light, the moral weight of being a guest in someone else\'s story.</p><p>Whether the output is prose, dispatch, exhibit, or letter, the mandate stays the same: respect the reader, honour the subject, leave ego at the crossing.</p>') !!}
                    </div>
                    <div class="flex flex-wrap gap-4 pt-2">
                        <a href="{{ cms_text($storySec, 'cta_primary_url', route('home').'#scroll-story') }}" class="btn btn-primary text-[10px] sm:text-[11px]">
                            {{ cms_text($storySec, 'cta_primary_label', 'See the scroll story') }}
                            <span class="pl-4 text-[14px]" aria-hidden="true">→</span>
                        </a>
                        <a
                            href="{{ cms_text($storySec, 'cta_secondary_url', 'mailto:info@notabenz.com') }}"
                            class="btn secondary-btn !text-dim-black border-btn"
                        >
                            {{ cms_text($storySec, 'cta_secondary_label', 'Interview & press') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endif

    {{-- Values --}}
    <section class="border-y border-[color-mix(in_srgb,var(--text-color)_10%,transparent)] bg-[color-mix(in_srgb,var(--secondary-color)_6%,white)] py-14 sm:py-16 md:py-20" aria-labelledby="about-values-heading">
        <div class="container">
            <div class="mb-12 max-w-xl md:mb-14">
                <h2 id="about-values-heading" class="syne-font text-xs font-extrabold uppercase tracking-[0.35em] text-secondary">What we protect</h2>
                <p class="mt-3 text-2xl font-bold leading-tight text-dim-black sm:text-3xl plarfair-font">
                    Values that steer every publication and partnership
                </p>
            </div>
            <ul class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ([
                    ['title' => __('Truth over noise'), 'body' => __('Clarity wins. We cut vanity metrics and write for readers who finish the page.')],
                    ['title' => __('Place as character'), 'body' => __('Geography is never wallpaper — cities, coasts, and crossings shape the plot.')],
                    ['title' => __('Art as language'), 'body' => __('Image, colour, and material extend the essay when words need air.')],
                    ['title' => __('Reader respect'), 'body' => __('No bait, no empty urgency. If it ships, it deserves your time.')],
                ] as $value)
                    <li class="flex flex-col rounded-2xl border border-dim-black/10 bg-white p-6 transition-transform hover:-translate-y-0.5 hover:shadow-md sm:p-7">
                        <span class="syne-font text-2xl font-extrabold text-primary/90" aria-hidden="true">—</span>
                        <h3 class="mt-3 syne-font text-sm font-extrabold uppercase tracking-tight text-dim-black sm:text-base">
                            {{ $value['title'] }}
                        </h3>
                        <p class="mt-3 flex-1 text-sm leading-relaxed text-dim-black/82 cormorant-font sm:text-[15px]">
                            {{ $value['body'] }}
                        </p>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

@if (cms_section_enabled($sections, 'pillars'))
    {{-- Creative pillars --}}
    <section class="bg-white py-14 sm:py-16 md:py-20 lg:py-28" aria-labelledby="about-pillars-heading">
        <div class="container">
            <div class="mx-auto max-w-3xl text-center">
                <h2 id="about-pillars-heading" class="syne-font text-xs font-extrabold uppercase tracking-[0.35em] text-secondary">{{ cms_text($pillarsSec, 'kicker', 'How the work shows up') }}</h2>
                <p class="mt-4 text-3xl font-bold leading-tight text-dim-black sm:text-4xl plarfair-font">
                    {{ cms_text($pillarsSec, 'heading', 'Three doors into the same house') }}
                </p>
                @php $pillarsIntro = cms_text($pillarsSec, 'intro', 'Each pillar feeds the others — none are silos. Pick an entry; the voice stays consistent.'); @endphp
                @if ($pillarsIntro !== '')
                    <p class="mt-4 text-base text-dim-black/78 cormorant-font sm:text-lg">
                        {{ $pillarsIntro }}
                    </p>
                @endif
            </div>
            <div class="mt-14 grid gap-8 md:grid-cols-3">
                @foreach ($pillarItems as $pi => $pillar)
                    <article class="group flex flex-col overflow-hidden rounded-2xl border border-dim-black/10 bg-secondary/4 transition-shadow hover:shadow-xl">
                        <div class="aspect-[16/11] overflow-hidden">
                            <img
                                src="{{ cms_asset($pillar['image'] ?? null, 'assets/images/stories-img-0'.(($pi % 3) + 1).'.png') }}"
                                alt="{{ $pillar['title'] ?? __('Creative pillar') }}"
                                class="h-full w-full object-cover transition duration-500 group-hover:scale-[1.03]"
                                loading="lazy"
                                decoding="async"
                            />
                        </div>
                        <div class="flex flex-1 flex-col p-6 sm:p-7">
                            <p class="manrope-font text-[10px] font-bold uppercase tracking-[0.3em] text-primary">{{ $pillar['label'] ?? __('Pillar') }}</p>
                            <h3 class="mt-2 syne-font text-lg font-extrabold uppercase text-dim-black">{{ $pillar['title'] ?? '' }}</h3>
                            <p class="mt-3 flex-1 text-sm leading-relaxed text-dim-black/85 cormorant-font sm:text-[15px]">
                                {{ $pillar['body'] ?? '' }}
                            </p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endif

@if (cms_section_enabled($sections, 'milestones'))
    {{-- The Thread / Timeline --}}
    @php
        $milestonesHeading = cms_text($milestonesSec, 'heading', 'Milestones along the path');
        $milestonesIntro = cms_text($milestonesSec, 'intro', 'Not a résumé — a spine. Each chapter taught a different skill in listening.');
    @endphp
    <section class="bg-[var(--text-color)] py-14 text-white sm:py-16 md:py-20 lg:py-28" aria-labelledby="about-timeline-heading">
        <div class="container">
            <div class="max-w-xl">
                <h2 id="about-timeline-heading" class="syne-font text-xs font-extrabold uppercase tracking-[0.35em] text-primary">
                    {{ cms_text($milestonesSec, 'kicker', 'The thread') }}
                </h2>
                @if ($milestonesHeading !== '')
                    <p class="mt-3 text-2xl font-bold leading-tight sm:text-3xl md:text-4xl plarfair-font">
                        {{ $milestonesHeading }}
                    </p>
                @endif
                @if ($milestonesIntro !== '')
                    <p class="mt-4 text-sm leading-relaxed text-white/72 cormorant-font sm:text-base">
                        {{ $milestonesIntro }}
                    </p>
                @endif
            </div>
            @if (count($milestoneItems) > 0)
                <ol class="relative mx-auto mt-14 max-w-3xl border-l-2 border-primary/35 pl-8 sm:pl-10">
                    @foreach ($milestoneItems as $i => $item)
                        @php
                            $title = trim((string) ($item['title'] ?? ''));
                            $body = trim((string) ($item['body'] ?? ''));
                        @endphp
                        @continue($title === '' && $body === '')
                        <li class="relative pb-12 last:pb-0">
                            <span class="absolute -left-[21px] top-1.5 flex h-3 w-3 -translate-x-1/2 rounded-full border-2 border-[var(--text-color)] bg-primary sm:-left-[25px] sm:top-2" aria-hidden="true"></span>
                            <p class="manrope-font text-[10px] font-bold uppercase tracking-[0.28em] text-primary/90">{{ str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) }}</p>
                            @if ($title !== '')
                                <h3 class="mt-2 syne-font text-lg font-extrabold  tracking-tight sm:text-xl">{{ $title }}</h3>
                            @endif
                            @if ($body !== '')
                                <p class="mt-2 max-w-prose text-sm leading-relaxed text-white/78 cormorant-font sm:text-[15px]">{{ $body }}</p>
                            @endif
                        </li>
                    @endforeach
                </ol>
            @endif
        </div>
    </section>
@endif

@if (cms_section_enabled($sections, 'quote'))
    @php
        $quoteBg = cms_asset(cms_text($quoteSec, 'background_image', 'assets/images/khan.jpg'));
    @endphp
    <section class="quote-banner" aria-label="{{ __('Featured quote') }}" style="--quote-banner-bg: url('{{ $quoteBg }}');">
        <div class="quote-banner__inner">
            <blockquote class="quote-banner__quote">
                <div class="quote-banner__text">{!! cms_html($quoteSec, 'text', 'Identity is not given. It is built — word by deliberate word.') !!}</div>
                <footer class="quote-banner__attribution tracking-[2.98px]">{{ cms_text($quoteSec, 'attribution', '— Mercedes A. Villamán') }}</footer>
            </blockquote>
        </div>
    </section>
@endif

@if (cms_section_enabled($sections, 'faq'))
    {{-- FAQ --}}
    <section class="bg-white py-14 sm:py-16 md:py-20" aria-labelledby="about-faq-heading">
        <div class="container max-w-3xl">
            <h2 id="about-faq-heading" class="text-center syne-font text-xs font-extrabold uppercase tracking-[0.35em] text-secondary">
                {{ cms_text($faqSec, 'kicker', 'Questions') }}
            </h2>
            @php $faqHeading = cms_text($faqSec, 'heading', 'Before you dive in'); @endphp
            @if ($faqHeading !== '')
                <p class="mt-3 text-center text-2xl font-bold text-[var(--text-color)] sm:text-3xl plarfair-font">
                    {{ $faqHeading }}
                </p>
            @endif
            @if (count($faqItems) > 0)
                <div class="mt-10 divide-y divide-[color-mix(in_srgb,var(--text-color)_12%,transparent)] border-y border-[color-mix(in_srgb,var(--text-color)_12%,transparent)]">
                    @foreach ($faqItems as $faq)
                        @php
                            $question = trim((string) ($faq['question'] ?? ''));
                            $answer = trim((string) ($faq['answer'] ?? ''));
                        @endphp
                        @continue($question === '')
                        <details class="group py-5 sm:py-6" name="about-faq">
                            <summary class="flex cursor-pointer list-none items-center justify-between gap-4 text-left manrope-font text-sm font-bold  tracking-wide text-[var(--text-color)] marker:content-none [&::-webkit-details-marker]:hidden">
                                <span>{{ $question }}</span>
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full border border-[color-mix(in_srgb,var(--text-color)_15%,transparent)] text-lg text-primary transition group-open:rotate-45" aria-hidden="true">+</span>
                            </summary>
                            @if ($answer !== '')
                                <p class="mt-4 text-base leading-relaxed text-[var(--text-color)]/82 cormorant-font sm:pr-8">
                                    {{ $answer }}
                                </p>
                            @endif
                        </details>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endif

@if (cms_section_enabled($sections, 'cta'))
    {{-- CTA --}}
    <section class="border-t border-[color-mix(in_srgb,var(--text-color)_10%,transparent)] bg-[color-mix(in_srgb,var(--secondary-color)_8%,white)] py-14 sm:py-16 md:py-20" aria-labelledby="about-cta-heading">
        <div class="container">
            <div class="relative overflow-hidden rounded-2xl border border-[color-mix(in_srgb,var(--text-color)_10%,transparent)] bg-white px-6 py-10 shadow-lg sm:px-10 sm:py-12 md:flex md:items-center md:justify-between md:gap-10 md:py-14 lg:px-14">
                <div class="pointer-events-none absolute -right-20 -top-20 h-56 w-56 rounded-full bg-primary/10 blur-3xl" aria-hidden="true"></div>
                <div class="relative max-w-xl space-y-3">
                    <h2 id="about-cta-heading" class="syne-font text-2xl font-extrabold uppercase leading-tight tracking-tight text-[var(--text-color)] sm:text-3xl">
                        {{ cms_text($ctaSec, 'heading', __('Stay with the narrative')) }}
                    </h2>
                    <p class="text-base text-[var(--text-color)]/78 cormorant-font sm:text-lg">
                        {!! cms_html($ctaSec, 'paragraph', __('Return to the full journey on the home page, or send a note if you\'re imagining something together.')) !!}
                    </p>
                </div>
                <div class="relative mt-8 flex shrink-0 flex-col gap-4 sm:flex-row md:mt-0">
                    <a href="{{ cms_text($ctaSec, 'cta_primary_url', route('home')) }}" class="btn btn-primary">
                        {{ cms_text($ctaSec, 'cta_primary_label', 'Back to home') }}
                        <span class="pl-[20px] text-[15px]" aria-hidden="true">→</span>
                    </a>
                    <a
                        href="{{ cms_text($ctaSec, 'cta_secondary_url', 'mailto:info@notabenz.com') }}"
                        class="btn btn-secondary border-btn"
                    >
                        {{ cms_text($ctaSec, 'cta_secondary_label', 'Email the studio') }}
                    </a>
                </div>
            </div>
        </div>
    </section>
@endif
</main>
@endsection

@push('scripts')
    <script>
        document.querySelectorAll('#about-main details[name="about-faq"]').forEach(function (details) {
            details.addEventListener('toggle', function () {
                if (!details.open) {
                    return;
                }
                document.querySelectorAll('#about-main details[name="about-faq"]').forEach(function (other) {
                    if (other !== details) {
                        other.removeAttribute('open');
                    }
                });
            });
        });
    </script>
@endpush
