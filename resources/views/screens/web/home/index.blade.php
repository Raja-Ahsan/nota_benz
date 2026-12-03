@extends('layouts.web.master')
@section('title', ($cmsPage->title ?? null) ?: 'Home')
@section('content')
@php
    $sections = $sections ?? [];
    $hero = $sections['hero'] ?? [];
    $tickerSec = $sections['ticker'] ?? [];
    $scrollStory = $sections['scroll_story'] ?? [];
    $quoteSec = $sections['quote'] ?? [];
    $storiesField = $sections['stories_field'] ?? [];
    $artifactsSec = $sections['identity_artifacts'] ?? [];
    $newsletterSec = $sections['newsletter'] ?? [];
    $sceneV = $sections['scene_v'] ?? [];
    $heroVideo = cms_asset(cms_text($hero, 'background_video', 'assets/video/hero-section-bg-video.mp4'));
@endphp
<main class="">
@if (cms_section_enabled($sections, 'hero'))
    {{-- Hero: video background; header (fixed) is visually on top of this section --}}
    <section class="relative isolate min-h-svh overflow-hidden" aria-label="{{ __('Hero') }}">
        {{-- Background video --}}
        <div class="pointer-events-none absolute inset-0 -z-10">
            <video
                class="absolute inset-0 h-full w-full object-cover"
                autoplay
                muted
                loop
                playsinline
                preload="auto">
                <source src="{{ $heroVideo }}" type="video/mp4" />
            </video>
            <div class="absolute inset-0 bg-gradient-to-r from-black/75 via-black/55 to-black/35" aria-hidden="true"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent"></div>

        </div>

        {{-- LIVE badge (top-right of hero) --}}
        <p class="pointer-events-none border border-white/10 rounded-full px-4 py-2 absolute right-4 top-20 z-20 text-[10px] font-medium uppercase tracking-wide text-white/40 sm:right-6 sm:top-24 lg:right-8 lg:top-28">
            <span class="mr-1.5 inline-block h-2 w-2 animate-pulse rounded-full bg-emerald-400 align-middle" aria-hidden="true"></span>
            {{ cms_text($hero, 'live_badge', 'LIVE NOW') }} <br>

        </p>
        <span class="text-white/10 text-[10px] font-semibold absolute right-5 md:top-38 z-20 top-30">{{ cms_text($hero, 'artist_name', 'Mercedes A. Villamán') }}</span>

        <div
            class="container relative z-10 flex  min-h-svh flex-col justify-center py-20 sm:px-6 sm:py-24 md:py-28 lg:px-8 lg:py-36">
            {{-- Extra top space so copy clears the fixed header --}}
            <div class="max-w-3xl space-y-8 pt-16 sm:pt-20 lg:pt-8">
                {{-- Scene label --}}
                <div class="flex items-center gap-3">
                    <span class="h-px w-8 shrink-0 bg-[var(--primary-color)] " aria-hidden="true"></span>
                    <p class=" italic text-white text-[16px]">
                        <span class="text-secondary manrope-font tracking-[3.6px]">{{ cms_text($hero, 'scene_label', 'SCENE I') }}</span> <span class="text-white/60 cormorant-font tracking-[1.38px]">{{ cms_text($hero, 'scene_rest', '— Identity Moment') }}</span>
                    </p>
                </div>

                {{-- Headline --}}
                <h1 class="banner-hd text-[40px] font-extrabold uppercase leading-[1.05] tracking-tight text-white  md:text-[80px] syne-font tracking-[4.16px]">
                    <span class="block">{{ cms_text($hero, 'heading_line_1', 'MY LIFE.') }}</span>
                    <span class="block">{{ cms_text($hero, 'heading_line_2', 'MY') }}</span>
                    <span class="block text-[var(--primary-color)] plarfair-font">{{ cms_text($hero, 'heading_accent', 'OPUS.') }}</span>
                </h1>

                {{-- Subcopy --}}
                <div class="space-y-1 font-sans text-[11px] text-white/50  md:text-[20px]">
                    <p class="font-medium  text-[14px] text-primary manrope-font tracking-[3.7px]">
                        {{ cms_text($hero, 'sub_line_1', 'NOTaBENZ - A PERSPECTIVE.') }}
                    </p>
                    <p class="font-medium italic tracking-wide cormorant-font tracking-[1.25px]">{{ cms_text($hero, 'sub_line_2', 'Not Because, But inSpite of') }}</p>
                </div>

                {{-- CTAs --}}
                <div class="flex flex-col gap-4 pt-2 sm:flex-row sm:flex-wrap sm:items-center sm:gap-5">
                    <a
                        href="{{ cms_text($hero, 'cta_primary_url', route('journey')) }}"
                        class="btn btn-primary">
                        {{ cms_text($hero, 'cta_primary_label', 'Down the Rabbit Hole') }}
                        <span class="pl-[20px] text-[15px]" aria-hidden="true">→</span>
                    </a>
                    <a
                        href="{{ cms_text($hero, 'cta_secondary_url', route('artifacts.index')) }}"
                        class="btn border-btn secondary-btn">
                       {{ cms_text($hero, 'cta_secondary_label', 'Discover Artifacts') }}
                    </a>
                </div>
            </div>
        </div>
    </section>
@endif
@if (cms_section_enabled($sections, 'ticker'))
    <!-- slider section -->
    @php
    $tickerWordsFromCms = collect(cms_list($tickerSec, 'words'))->pluck('word')->filter()->values()->all();
    $tickerWords = $tickerWordsFromCms !== [] ? $tickerWordsFromCms : [
    __('Tail Hiker'),
    __('Traveler'),
    __('Artist'),
    __('Pilgrim'),
    __('Storyteller'),
    __('Explorer'),
    __('Tail Hiker'),
    __('Writer'),
    __('Traveler'),
    __('Artist'),
    __('Pilgrim'),
    __('Storyteller'),
    __('Sun Dancer'),
    __('Tail Hiker'),
    ];
    @endphp
    <section
        class="home-ticker overflow-hidden bg-secondary py-4 shadow-inner"
        aria-label="{{ __('Tagline scroll') }}">
        <div class="home-ticker-track" role="presentation">
            @foreach (['a', 'b'] as $copy)
            <div
                class="flex shrink-0 items-center justify-center gap-10 whitespace-nowrap px-2  text-[18px] italic tracking-wide text-white  @if ($copy === 'b') select-none @endif cormorant-font tracking-[0.91px]"
                @if ($copy==='b' ) aria-hidden="true" @endif>
                @foreach ($tickerWords as $i => $word)
                @if ($i > 0)
                <span class="text-[28px] leading-none text-primary" aria-hidden="true">•</span>
                @endif
                <span>{{ $word }}</span>
                @endforeach
            </div>
            @endforeach
        </div>
    </section>
@endif

@if (cms_section_enabled($sections, 'scroll_story'))
    @php
    $cmsSlides = cms_list($scrollStory, 'slides');
    $defaultStoryImages = [
        'assets/images/client-image.png',
        'assets/images/new-slider-img-04.jpg',
        'assets/images/new-slider-img-03.jpg',
        'assets/images/slider-img-04.png',
    ];
    if ($cmsSlides !== []) {
        $storySlides = collect($cmsSlides)->map(function ($slide) {
            $body = array_values(array_filter([
                $slide['body_1'] ?? null,
                $slide['body_2'] ?? null,
            ]));

            return [
                'kicker_line' => $slide['kicker_line'] ?? '',
                'kicker_title' => $slide['kicker_title'] ?? '',
                'line1' => $slide['line1'] ?? '',
                'em' => $slide['em'] ?? '',
                'em_accent' => $slide['em_accent'] ?? '',
                'line2' => $slide['line2'] ?? '',
                'body' => $body,
                'progress' => $slide['progress'] ?? '',
                'image' => $slide['image'] ?? '',
            ];
        })->all();
    } else {
        $storySlides = [
            [
                'kicker_line' => '— ' . __('Take I'),
                'kicker_title' => ' — ' . __('The Origin'),
                'line1' => __('Born from a '),
                'em' => __('single Mother'),
                'em_accent' => '',
                'line2' => __(' — on a Carnival Day'),
                'body' => [
                    __('A Dominican born Dominiquena turned Dominirrican by the New York City Winters.'),
                    __('Mercedes A. Villaman tried not to be a Writer but could not. In spite of that, she tried to be a writer. And she always was. Mercedes tried to be an artist, hopscotching her way thru and through, she took notes, pictures, sounds and memories.'),
                ],
                'progress' => __('SCENE II') . ' — ' . __('Take I of IV'),
                'image' => $defaultStoryImages[0],
            ],
            [
                'kicker_line' => '— ' . __('Take II'),
                'kicker_title' => ' — ' . __('The Road'),
                'line1' => __(' Where in the world'),
                'em' => __(' is Mercedes '),
                'em_accent' => 'NOTaBENZ',
                'line2' => __('.'),
                'body' => [
                    __('The Camino de Santiago. The streets of Havana. Shikoku 88 Temples. Hopscotching through the world, Mercedes is always her own map.'),
                    __('Traveling is a journey toward Herself, A jump into the Mush Pit. Her odyssey toward the Multitude.'),
                ],
                'progress' => __('SCENE II') . ' — ' . __('Take II of IV'),
                'image' => $defaultStoryImages[1],
            ],
            [
                'kicker_line' => '— ' . __('Take III'),
                'kicker_title' => ' — ' . __('The Art'),
                'line1' => __("Graffiti.\nUrban Art. "),
                'em' => __('The Sound of Silence.'),
                'em_accent' => '',
                'line2' => '',
                'body' => [
                    __('Indifferent to galleries, some art lives on walls, in margins, in the gap between what is said and what is not. With eyes wide open NOTaBENZ listens.'),
                    __('"I tell you, if these were silent, the very stones would cry out." (Luke 19:37-40)'),
                ],
                'progress' => __('SCENE II') . ' — ' . __('Take III of IV'),
                'image' => $defaultStoryImages[2],
            ],
            [
                'kicker_line' => '— ' . __('Take IV'),
                'kicker_title' => ' — ' . __('The Philosophy'),
                'line1' => __('Identity is not'),
                'em' => __(' given'),
                'em_accent' => '',
                'line2' => __(". It is built —\nword by deliberate word."),
                'body' => [
                    __("What's in a name? NOTaBENZ is a refusal. A manifest. A signal. A code undefined by brands, labels or DNA"),
                    __('This is the world we are building, one story at a time. You are either in it, or you are still deciding. Both are fine. The door is always open.'),
                ],
                'progress' => __('SCENE IV') . ' — ' . __('Take IV of IV'),
                'image' => $defaultStoryImages[3],
            ],
        ];
    }
    $storyCount = max(1, count($storySlides));
    @endphp
    <section
        id="scroll-story"
        class="scroll-story relative"
        style="height: {{ $storyCount * 100 }}svh"
        aria-label="{{ __('Story gallery') }}"
        data-story-count="{{ $storyCount }}">
        <div
            class="scroll-story__sticky sticky top-0 z-0 flex min-h-svh w-full flex-col overflow-hidden">
            {{-- Full-viewport image stack (background) --}}
            <div class="pointer-events-none absolute inset-0 z-0" aria-hidden="true">
                <div class="absolute inset-0 overflow-hidden">
                    @foreach ($storySlides as $si => $slide)
                    <div
                        data-story-img
                        data-index="{{ $si }}"
                        role="img"
                        aria-label="{{ __('Story image') }} {{ $si + 1 }}"
                        class="absolute inset-0 bg-cover bg-center bg-no-repeat transition-[opacity,transform] duration-700 ease-out motion-reduce:transition-none"
                        style="background-image: url('{{ cms_asset($slide['image'] ?? null, $defaultStoryImages[$si] ?? $defaultStoryImages[0]) }}'); will-change: opacity; opacity: {{ $si === 0 ? '1' : '0' }};"></div>
                    @endforeach
                </div>
            </div>

            {{-- Mobile readability scrim so copy stays readable over full-bleed art --}}
            <div class="scroll-story__scrim pointer-events-none absolute inset-0 z-10 lg:hidden" aria-hidden="true"></div>

            {{-- Left: copy (editorial) over background — pointer-events-none so page scroll drives slides --}}
            <div
                class="scroll-story__copy pointer-events-none relative z-20 flex h-svh w-full max-w-2xl flex-col self-start px-4 pb-6 pt-24 sm:px-6 sm:pt-28 md:max-w-[min(100%,32rem)] lg:h-auto lg:min-h-svh lg:max-w-[min(100%,40rem)] lg:justify-center lg:px-8 lg:pb-0 lg:pt-20 xl:max-w-[40rem] xl:pl-14 2xl:pl-20">
                <div class="scroll-story__panels relative min-h-0 w-full flex-1 lg:min-h-svh">
                    @foreach ($storySlides as $index => $slide)
                    <div
                        class="scroll-story__panel @if ($index > 0) opacity-0 @else opacity-100 @endif absolute inset-0 flex flex-col justify-start overflow-hidden transition-opacity duration-700 ease-out lg:justify-center"
                        data-story-panel
                        data-index="{{ $index }}"
                        @if ($index> 0) inert @endif
                        @if ($index > 0) aria-hidden="true" @endif
                        >
                        <div class="scroll-story__panel-inner">
                            <p class="manrope-font text-[12px] font-bold text-secondary sm:text-[16px]">
                                <span class="uppercase tracking-widest">{{ $slide['kicker_line'] }}</span>
                                <span class="cormorant-font mt-0.5 block pl-0.5 text-[14px] italic normal-case tracking-wide text-[#333333] font-normal sm:mt-0 sm:ml-2 sm:inline sm:pl-0 sm:text-[16px] md:text-lg">{{ $slide['kicker_title'] }}</span>
                            </p>
                            <h2 class="mt-2 max-w-[400px] text-[18px] font-bold leading-[1.2] text-[var(--text-color)] sm:text-[20px] md:text-[40px] plarfair-font">
                                {{ $slide['line1'] }}<em class="font-normal italic text-secondary">{{ $slide['em'] }}@if (!empty($slide['em_accent']))<span class="jmh-typewriter-font not-italic">{{ $slide['em_accent'] }}</span>@endif</em>{{ $slide['line2'] }}
                            </h2>
                            <div class="scroll-story__body mt-4 max-w-[400px] space-y-3 font-normal text-[14px] leading-[1.6] text-[var(--text-color)] cormorant-font tracking-[0%] sm:mt-6 sm:space-y-4 sm:text-[16px] sm:leading-[35.52px]">
                                @foreach ($slide['body'] as $para)
                                <p>{{ $para }}</p>
                                @endforeach
                            </div>
                            <p
                                class="mt-5 flex flex-wrap items-center gap-x-2 text-[12px] font-medium uppercase text-secondary manrope-font tracking-[2.4px] sm:mt-8 sm:text-[16px]"
                                data-story-step>
                                <span class="shrink-0 text-[22px] leading-none text-primary sm:text-[28px]" aria-hidden="true">•</span>
                                <span>{{ $slide['progress'] }}</span>
                            </p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endif

@if (cms_section_enabled($sections, 'quote'))
    {{-- Editorial quote banner (styles: resources/css/app.css `.quote-banner*`) --}}
    @php
        $quoteBg = cms_asset(cms_text($quoteSec, 'background_image', 'assets/images/khan.jpg'));
    @endphp
    <section
        class="quote-banner"
        aria-label="Featured quote"
        style="--quote-banner-bg: url('{{ $quoteBg }}');">
        <div class="quote-banner__inner">
            <blockquote class="quote-banner__quote">
                <div class="quote-banner__text">
                    {!! cms_html($quoteSec, 'text', '"Yo misma fui mi ruta. I was my own route."') !!}
                </div>
                <footer class="quote-banner__attribution tracking-[2.98px]">{{ cms_text($quoteSec, 'attribution', '— Julia de Burgos') }}</footer>
            </blockquote>
        </div>
    </section>
@endif

@if (cms_section_enabled($sections, 'stories_field'))
    {{-- Stories from the Field (styles: resources/css/app.css `.stories-field*`) --}}
    <section class="stories-field" aria-labelledby="stories-field-heading">
        <div class="container">
            <div class="stories-field__inner">
                <div class="stories-field__header">
                    <div class="stories-field__intro">
                        <p class="stories-field__kicker">
                            <span class="stories-field__kicker-line" aria-hidden="true"></span>
                            <span class="stories-field__kicker-scene manrope-font">{{ cms_text($storiesField, 'scene_label', 'SCENE III') }}</span>
                            <span class="stories-field__kicker-rest cormorant-font">{{ cms_text($storiesField, 'scene_rest', '— The Writing') }}</span>
                        </p>
                        <h2 id="stories-field-heading" class="stories-field__title">
                            <span class="stories-field__title-line font-playfair">{{ cms_text($storiesField, 'title_line_1', 'Stories from') }}</span>
                            <span class="stories-field__title-line stories-field__title-line--accent  ">{{ cms_text($storiesField, 'title_line_2', ' the Field') }}</span>
                        </h2>
                    </div>
                    <a href="{{ cms_text($storiesField, 'all_link_url', route('blog.index')) }}" class="stories-field__all-link">{{ cms_text($storiesField, 'all_link_label', 'All stories') }} <span aria-hidden="true">→</span></a>
                </div>

                @php
                    $featuredHomeBlogs = collect($featuredBlogs ?? []);
                    if ($featuredHomeBlogs->isNotEmpty()) {
                        $storyCards = $featuredHomeBlogs->values()->map(function ($blog, $ci) {
                            return [
                                'image' => $blog->featuredImageUrl() ?: asset('assets/images/stories-img-0'.(($ci % 3) + 1).'.png'),
                                'category' => $blog->category?->name ?? '',
                                'title' => $blog->title,
                                'meta' => $blog->homeStoriesMeta(),
                                'url' => route('blog.show', $blog->slug),
                                'featured' => $ci === 0,
                                'absolute_image' => true,
                            ];
                        })->all();
                    } else {
                        $storyCards = cms_list_or_default($storiesField, 'cards', 'stories_field');
                    }
                @endphp
                <div class="stories-field__grid">
                    @foreach ($storyCards as $ci => $card)
                        @php
                            $isFeatured = filter_var($card['featured'] ?? ($ci === 0), FILTER_VALIDATE_BOOLEAN);
                            $cardImg = ! empty($card['absolute_image'])
                                ? ($card['image'] ?? asset('assets/images/stories-img-0'.(($ci % 3) + 1).'.png'))
                                : cms_asset($card['image'] ?? null, 'assets/images/stories-img-0'.(($ci % 3) + 1).'.png');
                        @endphp
                        <div class="stories-field__card {{ $isFeatured ? 'stories-field__card--feature' : 'stories-field__card--compact' }}">
                            <div
                                class="stories-field__card-media"
                                style="--stories-field-card-bg: url('{{ $cardImg }}')"
                                role="img"
                                aria-hidden="true"></div>
                            <div class="stories-field__card-overlay" aria-hidden="true"></div>
                            <div class="stories-field__card-body">
                                <p class="text-primary font-manrope tracking-[2.4px] uppercase font-bold">
                                    <span class="stories-field__category-label {{ $isFeatured ? 'flex items-center gap-2' : '' }}">{{ $card['category'] ?? '' }}</span>
                                </p>
                                <h3 class="stories-field__card-title {{ $isFeatured ? '' : 'stories-field__card-title--sm' }}">{{ $card['title'] ?? '' }}</h3>
                                <div class="stories-field__card-meta-row">
                                    <p class="stories-field__meta">{{ $card['meta'] ?? '' }}</p>
                                    <a href="{{ $card['url'] ?? '#' }}" class="text-primary manrope-font tracking-[2.4px] uppercase font-bold">Read <span aria-hidden="true">→</span></a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endif

@if (cms_section_enabled($sections, 'identity_artifacts'))
    {{-- SCENE IV — Identity Artifacts (styles: resources/css/app.css `.identity-artifacts*`) --}}
    <section class="identity-artifacts relative" aria-labelledby="identity-artifacts-heading">
        <div class="container">
            <header class="identity-artifacts__header">
                <div class="identity-artifacts__intro">
                    <p class="identity-artifacts__kicker">
                        <span class="identity-artifacts__kicker-line" aria-hidden="true"></span>
                        <span class="identity-artifacts__kicker-scene manrope-font">{{ cms_text($artifactsSec, 'scene_label', 'SCENE IV') }}</span>
                        <span class="identity-artifacts__kicker-rest cormorant-font">{{ cms_text($artifactsSec, 'scene_rest', '— Identity Artifacts') }}</span>
                    </p>
                    <h2 id="identity-artifacts-heading" class="identity-artifacts__title plarfair-font">
                        <span class="identity-artifacts__title-line">{{ cms_text($artifactsSec, 'title_line_1', 'OBJECTS OF') }}</span>
                        <span class="identity-artifacts__title-line identity-artifacts__title-line--accent">{{ cms_text($artifactsSec, 'title_line_2', ' DESIRE') }}</span>
                    </h2>
                    <p class="identity-artifacts__sub cormorant-font">
                        {{ cms_text($artifactsSec, 'sub', 'Look and Shop - Get or Give') }}
                    </p>
                </div>
                <a href="{{ route('artifacts.index') }}" class="identity-artifacts__browse manrope-font">
                    {{ cms_text($artifactsSec, 'browse_label', 'Browse all') }} <span class="identity-artifacts__browse-chevron" aria-hidden="true">&gt;</span>
                </a>
            </header>

            <div class="identity-artifacts__grid" role="list">
                @php
                $galleryPlaceholder = asset('assets/images/placeholders/img-not-available.png');
                @endphp
                @forelse (($galleryProducts ?? collect()) as $product)
                @php
                $primaryImg = $product->images->where('is_primary', 1)->first()
                ?? $product->images->first();
                $imgSrc = $primaryImg?->publicUrl() ?: $galleryPlaceholder;
                $cardVariant = min($loop->iteration, 4);
                @endphp
                <article class="identity-artifacts__card identity-artifacts__card--{{ $cardVariant }}" role="listitem">
                    <a href="{{ route('artifacts.show', $product) }}" class="block text-inherit no-underline focus:outline-none focus-visible:ring-2 focus-visible:ring-[var(--primary-color)] rounded-lg">
                        <div class="identity-artifacts__media">
                            <img
                                class="identity-artifacts__img"
                                src="{{ $imgSrc }}"
                                width="480"
                                height="640"
                                alt="{{ $product->name }}"
                                loading="lazy">
                        </div>
                        <div class="identity-artifacts__body">
                            <p class="identity-artifacts__category manrope-font">{{ $product->category?->name ?? __('Artifacts') }}</p>
                            <h3 class="identity-artifacts__name plarfair-font">{{ $product->name }}</h3>
                            <p class="identity-artifacts__price manrope-font">
                                @if ($product->isVariable() && $product->from_price !== null && $product->to_price !== null)
                                <span class="identity-artifacts__price-current">{{ $product->listingPriceLabel() }}</span>
                                @else
                                <span class="identity-artifacts__price-current">${{ number_format((float) $product->price, 2) }}</span>
                                @endif
                            </p>
                        </div>
                    </a>
                </article>
                @empty
                <p class="identity-artifacts__sub col-span-full text-center text-neutral-500">
                    {{ __('Artifacts coming soon.') }}
                </p>
                @endforelse
            </div>
        </div>
    </section>
@endif

@if (cms_section_enabled($sections, 'insta_gallery'))
    @php
        $instaSec = $sections['insta_gallery'] ?? [];
        $instaTopImages = collect(cms_list_or_default($instaSec, 'top_images', 'insta_gallery'))->pluck('src')->filter()->values()->all();
        $instaBottomImages = collect(cms_list_or_default($instaSec, 'bottom_images', 'insta_gallery'))->pluck('src')->filter()->values()->all();
    @endphp

    {{-- Instagram gallery marquee (Slick; styles: `.insta-gallery*`) --}}
    <section class="insta-gallery overflow-hidden" aria-label="{{ __('Instagram gallery') }}">
        <div class="container insta-gallery__heading-wrap">
            <a
                href="{{ cms_text($instaSec, 'handle_url', 'https://www.instagram.com/villamanmercedes/') }}"
                class="insta-gallery__handle manrope-font"
                target="_blank"
                rel="noopener noreferrer">
                <span class="insta-gallery__handle-icon" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="3" width="18" height="18" rx="5" ry="5" />
                        <circle cx="12" cy="12" r="4" />
                        <circle cx="17.5" cy="6.5" r="1.2" fill="currentColor" stroke="none" />
                    </svg>
                </span>
                <span class="insta-gallery__handle-text">{{ cms_text($instaSec, 'handle_label', '@villamanmercedes') }}</span>
            </a>
        </div>

        <div class="insta-gallery__rail insta-gallery__rail--top">
            <div class="insta-gallery__axis insta-gallery__axis--flip">
                <div class="insta-gallery__slider js-insta-slider-top">
                    @foreach ($instaTopImages as $src)
                    <div class="insta-gallery__slide">
                        <div class="insta-gallery__slide-inner">
                            <img class="insta-gallery__thumb" src="{{ cms_asset($src) }}" width="160" height="160" loading="lazy" alt="">
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="insta-gallery__rail insta-gallery__rail--bottom">
            <div class="insta-gallery__slider js-insta-slider-bottom">
                @foreach ($instaBottomImages as $src)
                <div class="insta-gallery__slide">
                    <div class="insta-gallery__slide-inner">
                        <img class="insta-gallery__thumb" src="{{ cms_asset($src) }}" width="160" height="160" loading="lazy" alt="">
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
@endif

@if (cms_section_enabled($sections, 'newsletter'))
    {{-- Newsletter / inner circle --}}
    <section
        class="newsletter-section relative isolate overflow-hidden"
        aria-labelledby="newsletter-heading"
        style="background-image: url('{{ cms_asset(cms_text($newsletterSec, 'background_image', 'assets/images/new-letter-bg.png')) }}'); background-size: cover; background-position: center; background-repeat: no-repeat;">


        <div class="relative z-10 mx-auto flex max-w-4xl flex-col items-center px-4 py-20 text-center sm:px-6 md:py-24 lg:px-8 lg:py-28">
            <!-- <p class="flex items-center justify-center gap-2 manrope-font text-[16px] font-semibold uppercase tracking-[0.32em] text-primary">
                <span class="h-px w-7 shrink-0 bg-primary sm:w-8" aria-hidden="true"></span>
                <span>{{ cms_text($newsletterSec, 'kicker', 'Inner circle') }}</span>
            </p> -->

            <h2
                id="newsletter-heading"
                class="mt-5 max-w-lg plarfair-font text-[30px] font-bold leading-[1.2] tracking-tight text-white sm:max-w-2xl md:mt-6 md:text-[40px] md:leading-[1.15]">
                <span class="block">{{ cms_text($newsletterSec, 'heading', 'Getting Word') }}</span>
            </h2>

            <p class="mt-3 max-w-md plarfair-font text-[16px] italic leading-relaxed text-secondary sm:mt-4 md:text-[18px]">
            {{ cms_text($newsletterSec, 'sub', 'No Noise. From Time to time, you’ll get word to stay in touch') }}
            </p>

            <form
                id="newsletter-form"
                class="mt-8 pb-[120px] flex w-full max-w-md flex-col shadow-[0_12px_40px_rgba(0,0,0,0.35)] sm:mt-10 sm:flex-row sm:shadow-none"
                action="{{ route('newsletter.store') }}"
                method="post"
                novalidate>
                @csrf
                <label for="newsletter-email" class="sr-only">Email address</label>
                <input
                    id="newsletter-email"
                    name="email"
                    type="email"
                    inputmode="email"
                    autocomplete="email"
                    required
                    placeholder="{{ cms_text($newsletterSec, 'placeholder', 'your@email.com') }}"
                    class="min-h-[52px] w-full min-w-0 flex-1 border-0 bg-white px-4 py-3.5 manrope-font text-base text-neutral-900 placeholder:text-neutral-400 focus-visible:z-10 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-0 focus-visible:outline-primary sm:min-h-[56px] sm:py-4" />
                <button
                    type="submit"
                    id="newsletter-submit-btn"
                    class="min-h-[52px] w-full shrink-0 bg-primary px-6 py-3.5 manrope-font text-[11px] font-bold uppercase tracking-[0.22em] text-black transition-opacity hover:opacity-90 focus-visible:z-10 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white sm:min-h-[56px] sm:w-auto sm:px-8">
                    {{ cms_text($newsletterSec, 'button_label', 'GET WORD') }}
                </button>
            </form>
            <div class="w-full max-w-[367px] mx-auto border-t border-2 border-white/10"></div>
        </div>
    </section>
@endif

@if (cms_section_enabled($sections, 'scene_v'))
    {{-- Scene V — connection CTA --}}
    @php
        $sceneSocials = cms_list($sceneV, 'socials');
        if ($sceneSocials === []) {
            $sceneSocials = [
                ['label' => 'Facebook', 'url' => '#', 'icon' => 'assets/images/social-icon-01.png'],
                ['label' => 'Instagram', 'url' => 'https://www.instagram.com/villamanmercedes/', 'icon' => 'assets/images/social-icon-02.png'],
                ['label' => 'TikTok', 'url' => '#', 'icon' => 'assets/images/social-icon-03.png'],
                ['label' => 'YouTube', 'url' => '#', 'icon' => 'assets/images/social-icon-04.png'],
                ['label' => 'X', 'url' => '#', 'icon' => 'assets/images/social-icon-05.png'],
            ];
        }
    @endphp
    <section
        class="scene-v relative -mt-px overflow-hidden  bg-cover bg-center bg-no-repeat py-24 md:flex md:items-center md:justify-center md:py-32 lg:py-40"
        style="background-image: url('{{ cms_asset(cms_text($sceneV, 'background_image', 'assets/images/scene-v-bg-image.png')) }}');"
        aria-labelledby="scene-v-heading">

        <div class="relative z-10 mx-auto flex w-full max-w-4xl flex-col items-center px-4 text-center sm:px-6 lg:max-w-5xl lg:px-8">
            <div class="flex w-full max-w-2xl flex-col items-center">
                <div class="flex items-center justify-center gap-3 sm:gap-4">
                    <span class="h-px w-7 shrink-0 bg-primary sm:w-8" aria-hidden="true"></span>
                    <p class="shrink-0 text-center text-[13px] leading-snug sm:text-[16px]">
                        <span class="manrope-font font-bold uppercase tracking-[0.22em] text-primary">{{ cms_text($sceneV, 'scene_label', 'Scene V') }}</span>
                        <span class="cormorant-font text-[13px] font-normal italic tracking-[1.2px] text-white/90 sm:text-[16px]">{{ cms_text($sceneV, 'scene_rest', '— The Connection') }}</span>
                    </p>
                </div>
                <img
                    src="{{ cms_asset(cms_text($sceneV, 'divider_image', 'assets/images/center-line.png')) }}"
                    alt=""
                    width="80"
                    height="60"
                    decoding="async"
                    class="mx-auto mt-3 block h-auto object-contain object-center sm:mt-4  mb-4"
                    aria-hidden="true" />
            </div>

            <h2
                id="scene-v-heading"
                class="plarfair-font mt-8  text-[30px] font-bold leading-[1.18] tracking-tight text-white  sm:mt-10   md:text-[80px] md:leading-[1.12] lg:mt-12 ">
                {!! nl2br(e(cms_text($sceneV, 'heading', 'Find NOTaBENZ'))) !!}
            </h2>

            <p class="plarfair-font mt-3  text-[30px] italic leading-[1] tracking-[-2.4px] text-secondary md:mt-4 md:text-[80px]  ">
                {!! nl2br(e(cms_text($sceneV, 'heading_accent', 'You just entered a world.'))) !!}
            </p>

            <p class="cormorant-font mt-8 max-w-xl text-[16px] italic leading-[1.7] tracking-[0%] text-white/60  sm:mt-10 sm:max-w-2xl md:text-[20px]">
                {{ cms_text($sceneV, 'sub', 'Follow the work across platforms.') }}
            </p>

            <div class="mt-10 flex w-full max-w-xl flex-col items-stretch gap-4 sm:mt-12 sm:flex-row sm:items-center sm:justify-center sm:gap-5">
                <a
                    href="{{ cms_text($sceneV, 'cta_primary_url', route('journey')) }}"
                    class="btn btn-primary w-full justify-center sm:w-auto sm:min-w-[14rem]">
                    {{ cms_text($sceneV, 'cta_primary_label', 'Enter the full world') }}
                    <span class="pl-4 text-[15px]" aria-hidden="true">→</span>
                </a>
                <a
                    href="{{ cms_text($sceneV, 'cta_secondary_url', route('hello')) }}"
                    class="btn secondary-btn border-btn">
                    {{ cms_text($sceneV, 'cta_secondary_label', 'Send a message') }}
                </a>
            </div>

            <ul class="mt-14 flex list-none flex-wrap items-center justify-center gap-5 sm:mt-16 md:gap-7" role="list">
                @foreach ($sceneSocials as $social)
                <li>
                    <a
                        href="{{ $social['url'] ?? '#' }}"
                        class="social-icon"
                        @if (! empty($social['url']) && str_starts_with((string) $social['url'], 'http')) target="_blank" rel="noopener noreferrer" @endif
                        aria-label="{{ $social['label'] ?? __('Social') }}">
                        <img
                            src="{{ cms_asset($social['icon'] ?? null, 'assets/images/social-icon-01.png') }}"
                            alt="{{ $social['label'] ?? 'social' }}"
                            class="h-[13px] w-[13px] object-contain " />
                    </a>
                </li>
                @endforeach
            </ul>
        </div>
    </section>
@endif
</main>

<script>
    (function() {
        const root = document.getElementById('scroll-story');
        if (!root) return;
        const count = Math.max(1, parseInt(root.getAttribute('data-story-count') || '4', 10));
        const panels = root.querySelectorAll('[data-story-panel]');
        const bgLayers = root.querySelectorAll('[data-story-img]');

        function yOffset(el) {
            return el.getBoundingClientRect().top + window.scrollY;
        }

        function onScroll() {
            const start = yOffset(root);
            const h = root.offsetHeight;
            const hWin = window.innerHeight;
            const maxScroll = Math.max(1, h - hWin);
            const y = window.scrollY;
            const p = Math.max(0, Math.min(1, (y - start) / maxScroll));
            let i = Math.min(
                count - 1,
                Math.floor(p * count + 1e-6)
            );
            if (p >= 0.999) {
                i = count - 1;
            }

            panels.forEach((panel, j) => {
                const on = j === i;
                panel.classList.toggle('opacity-0', !on);
                panel.classList.toggle('opacity-100', on);
                if (on) {
                    panel.removeAttribute('inert');
                    panel.removeAttribute('aria-hidden');
                } else {
                    panel.setAttribute('inert', '');
                    panel.setAttribute('aria-hidden', 'true');
                }
            });

            bgLayers.forEach((layer, j) => {
                const on = j === i;
                layer.style.opacity = on ? '1' : '0';
                layer.style.zIndex = on ? '2' : '0';
            });
        }

        window.addEventListener('scroll', onScroll, {
            passive: true
        });
        window.addEventListener('resize', onScroll, {
            passive: true
        });
        window.addEventListener('load', onScroll);
        onScroll();
    })();
</script>
@endsection

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css">
@endpush

@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>
<script>
    (function() {
        if (typeof jQuery === 'undefined' || !jQuery.fn.slick) {
            return;
        }
        var $ = jQuery;
        var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        function instaMarqueeOptions() {
            return {
                infinite: true,
                slidesToShow: 1,
                slidesToScroll: 1,
                variableWidth: true,
                arrows: false,
                dots: false,
                autoplay: !reduceMotion,
                autoplaySpeed: 1,
                speed: 26000,
                cssEase: 'linear',
                pauseOnHover: false,
                pauseOnFocus: false,
                waitForAnimate: false,
                swipe: false,
                touchMove: false,
                accessibility: false,
                draggable: false,
            };
        }

        $(function() {
            var $top = $('.js-insta-slider-top');
            var $bottom = $('.js-insta-slider-bottom');
            if ($top.length) {
                $top.slick(instaMarqueeOptions());
            }
            if ($bottom.length) {
                $bottom.slick(instaMarqueeOptions());
            }
        });
    })();

    (function () {
        const form = document.getElementById('newsletter-form');
        if (!form) return;

        const submitBtn = document.getElementById('newsletter-submit-btn');
        const btnOriginalHtml = submitBtn ? submitBtn.innerHTML : '';

        form.addEventListener('submit', async function (e) {
            e.preventDefault();

            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.textContent = @json(__('Sending…'));
            }

            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: new FormData(form),
                });

                const data = await response.json().catch(() => ({}));

                if (response.ok && data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: data.message || @json(__('You\'re in — welcome to the Inner Circle.')),
                        showConfirmButton: false,
                        timer: 2200,
                    });
                    form.reset();
                    return;
                }

                if (response.status === 422 && data.errors) {
                    const firstError = Object.values(data.errors)[0];
                    Swal.fire({
                        icon: 'warning',
                        title: @json(__('Please check your email')),
                        text: Array.isArray(firstError) ? firstError[0] : (data.message || ''),
                    });
                    return;
                }

                Swal.fire({
                    icon: 'error',
                    title: @json(__('Something went wrong')),
                    text: data.message || @json(__('Please try again in a moment.')),
                });
            } catch (err) {
                Swal.fire({
                    icon: 'error',
                    title: @json(__('Network error')),
                    text: @json(__('Check your connection and try again.')),
                });
            } finally {
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = btnOriginalHtml;
                }
            }
        });
    })();
</script>
@endpush