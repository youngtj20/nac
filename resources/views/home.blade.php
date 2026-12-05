@extends('layouts.app')

@section('meta_description', setting('meta_description', 'The National Addressing Council provides strategic direction and policy guidance for Nigeria\'s National Addressing System.'))

@section('content')
    {{-- Hero --}}
    @if (content_enabled('home.sections.hero'))
    <section class="relative overflow-hidden bg-white">
        <div class="pointer-events-none absolute inset-0 bg-wave opacity-80" aria-hidden="true"></div>
        <div class="pointer-events-none absolute -right-24 top-10 h-80 w-80 rounded-full bg-mint-100/70 blur-3xl" aria-hidden="true"></div>

        <div class="container-x relative">
            <div class="grid">
                @foreach ($slides as $index => $slide)
                    @php
                        $title = $slide->title;
                        $highlight = content('home.hero.highlight');
                        $titleParts = str_contains($title, $highlight) ? explode($highlight, $title, 2) : null;
                        $image = media_url($slide->image, content_image('home.hero.fallback_image'));
                    @endphp

                    <div data-slide class="hero-slide relative col-start-1 row-start-1 {{ $index === 0 ? 'is-active' : '' }}" aria-hidden="{{ $index === 0 ? 'false' : 'true' }}" @if ($index !== 0) inert @endif>
                        <div class="grid items-center gap-10 py-9 pb-16 lg:grid-cols-12 lg:gap-10 lg:py-14 lg:pb-20">
                            <div class="lg:col-span-7">
                                <p class="flex items-center gap-2.5 text-[12px] font-semibold tracking-[-0.01em] text-ink/65">
                                    <span class="h-px w-6 bg-brand-600"></span>
                                    {{ $slide->eyebrow }}
                                </p>
                                <h1 class="display-1 mt-5 max-w-[680px] text-ink">
                                    @if ($titleParts)
                                        <span class="block">{{ trim($titleParts[0]) }}</span>
                                        <span class="block lg:whitespace-nowrap"><span class="hero-highlight">{{ $highlight }}</span></span>
                                        @if (trim($titleParts[1] ?? '') !== '')
                                            <span class="block">{{ trim($titleParts[1]) }}</span>
                                        @endif
                                    @else
                                        {{ $title }}
                                    @endif
                                </h1>
                                <p class="mt-5 max-w-xl text-[1.0625rem] leading-relaxed text-muted">{{ $slide->subtitle }}</p>

                                <div class="mt-7 flex flex-wrap items-center gap-3">
                                    @if ($slide->cta_label)
                                        <a href="{{ url($slide->cta_url ?: '/about') }}" class="btn-primary group whitespace-nowrap">
                                            {{ $slide->cta_label }}
                                            <x-icon name="arrow-right" class="h-4 w-4 transition-transform group-hover:translate-x-0.5" />
                                        </a>
                                    @endif
                                    @if ($slide->secondary_label)
                                        <a href="{{ url($slide->secondary_url ?: '/national-addressing-system') }}" class="group inline-flex items-center gap-3 rounded-xl bg-navy-900 px-4 py-3 text-white transition hover:bg-navy-700">
                                            <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-white/10 text-mint-300">
                                                <x-icon name="compass" class="h-4 w-4" />
                                            </span>
                                            <span class="leading-tight">
                                                <span class="block text-[9.5px] font-medium uppercase tracking-[0.1em] text-white/45">{{ content('home.hero.explore_label') }}</span>
                                                <span class="mt-0.5 block text-[12px] font-semibold">{{ $slide->secondary_label }}</span>
                                            </span>
                                            <x-icon name="arrow-right" class="ml-1 h-3.5 w-3.5 shrink-0 text-white/50 transition group-hover:translate-x-0.5 group-hover:text-white" />
                                        </a>
                                    @endif
                                </div>

                                <div class="mt-6 flex flex-wrap items-center gap-x-5 gap-y-2">
                                    <a href="{{ route('publications.index') }}" class="link-arrow text-[13px]">
                                        {{ content('home.hero.resources_label') }}
                                        <x-icon name="arrow-right" class="h-3.5 w-3.5" />
                                    </a>
                                    <span class="h-1 w-1 rounded-full bg-mint-400"></span>
                                    <a href="{{ route('contact.show', ['category' => 'Partnership opportunities']) }}" class="text-[13px] font-semibold text-ink/50 transition hover:text-brand-800">{{ content('home.hero.stakeholder_label') }}</a>
                                </div>

                                <div class="mt-8 flex flex-wrap items-center gap-x-6 gap-y-2.5 text-[11.5px] text-ink/45">
                                    <span class="inline-flex items-center gap-2"><x-icon name="shield" class="h-3.5 w-3.5 text-brand-600" /> {{ content('home.hero.trust_one') }}</span>
                                    <span class="inline-flex items-center gap-2"><x-icon name="check-circle" class="h-3.5 w-3.5 text-brand-600" /> {{ content('home.hero.trust_two') }}</span>
                                    <span class="inline-flex items-center gap-2"><x-icon name="map" class="h-3.5 w-3.5 text-brand-600" /> {{ content('home.hero.trust_three') }}</span>
                                </div>
                            </div>

                            <div class="relative lg:col-span-5">
                                <div class="relative overflow-hidden rounded-[24px] shadow-lift">
                                    <img src="{{ $image }}" alt="Nigerian streets, communities and digital mapping" class="aspect-[4/3] w-full object-cover" fetchpriority="{{ $index === 0 ? 'high' : 'low' }}">
                                    <div class="absolute inset-0 bg-gradient-to-t from-navy-900/70 via-navy-900/10 to-transparent"></div>
                                    <span class="absolute left-4 top-4 rounded-md bg-brand-800 px-3 py-2 text-[9px] font-bold uppercase tracking-[0.12em] text-white">{{ content('home.hero.image_badge_top') }}</span>
                                    <span class="absolute bottom-4 right-4 rounded-md bg-white/95 px-3 py-2 text-[9px] font-bold uppercase tracking-[0.1em] text-brand-900">{{ content('home.hero.image_badge_bottom') }}</span>
                                </div>

                                <div class="absolute -bottom-7 -left-3 hidden w-[248px] rounded-xl border border-line bg-white p-4 shadow-lift sm:block lg:-left-6">
                                    <div class="flex items-center justify-between">
                                        <span class="text-[9px] font-bold uppercase tracking-[0.12em] text-ink/40">{{ content('home.hero.verify_label') }}</span>
                                        <span class="badge bg-mint-100 text-brand-800">{{ content('home.hero.verify_badge') }}</span>
                                    </div>
                                    <p class="mt-2 font-mono text-[15px] font-bold tracking-[0.02em] text-brand-900">{{ content('global.sample_code') }}</p>
                                    <p class="mt-1 text-[12px] text-ink/45">{{ content('global.sample_address') }}</p>
                                    <a href="{{ route('address.lookup') }}" class="mt-2.5 inline-flex items-center gap-1.5 text-[12px] font-semibold text-brand-700 hover:text-brand-900">
                                        {{ content('home.hero.verify_link_label') }}
                                        <x-icon name="arrow-up-right" class="h-3 w-3" />
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="flex items-center justify-between gap-4 border-t border-line/80 py-4">
                <div class="flex items-center gap-2.5">
                    @foreach ($slides as $index => $slide)
                        <button type="button" data-slide-dot aria-selected="{{ $index === 0 ? 'true' : 'false' }}" aria-label="Show slide {{ $index + 1 }}" class="h-[3px] w-9 rounded-full bg-ink/15 transition-all [&.is-active]:w-12 [&.is-active]:bg-brand-700"></button>
                    @endforeach
                    <span class="ml-2 text-[10px] font-semibold tracking-[0.12em] text-ink/35">{{ content('home.hero.slider_label') }}</span>
                </div>
                <div class="flex items-center gap-2">
                    <button type="button" data-slide-prev aria-label="Previous slide" class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-line text-ink/50 transition hover:border-brand-400 hover:text-brand-800">
                        <x-icon name="chevron-left" class="h-4 w-4" />
                    </button>
                    <button type="button" data-slide-next aria-label="Next slide" class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-line text-ink/50 transition hover:border-brand-400 hover:text-brand-800">
                        <x-icon name="chevron-right" class="h-4 w-4" />
                    </button>
                </div>
            </div>
        </div>
    </section>

        @endif

{{-- Structural statistics --}}
    @if (content_enabled('home.sections.stats'))
    <section class="border-y border-line bg-white">
        <div class="container-x">
            <div class="grid grid-cols-2 divide-line lg:grid-cols-4 lg:divide-x">
                @foreach ([
                    ['stat_jurisdictions_value', 'stat_jurisdictions_label', 'map'],
                    ['stat_lga_total_value', 'stat_lga_total_label', 'building'],
                    ['stat_programmes_value', 'stat_programmes_label', 'layers'],
                    ['stat_standard_value', 'stat_standard_label', 'book'],
                ] as $index => [$valueKey, $labelKey, $icon])
                    <div class="flex items-start justify-between gap-3 py-6 {{ $index < 2 ? 'border-b border-line lg:border-b-0' : '' }} {{ $index % 2 === 0 ? 'pr-5' : 'pl-5 lg:pl-6' }} {{ $index > 0 ? 'lg:pl-6' : '' }}">
                        <div>
                            <p class="font-display text-[1.8rem] font-extrabold leading-none tracking-[-0.04em] text-brand-900">{{ setting($valueKey, '—') }}</p>
                            <p class="mt-2 text-[11px] font-semibold uppercase tracking-[0.1em] text-muted">{{ setting($labelKey, '') }}</p>
                        </div>
                        <x-icon :name="$icon" class="mt-1 h-5 w-5 text-mint-400" />
                    </div>
                @endforeach
            </div>
        </div>
    </section>

        @endif

{{-- Why addressing matters --}}
    @if (content_enabled('home.sections.why'))
    <section id="why-addressing" class="section relative overflow-hidden bg-mint-50">
        <div class="pointer-events-none absolute inset-0 bg-contour opacity-70" aria-hidden="true"></div>
        <div class="container-x relative">
            <div class="mx-auto max-w-3xl text-center">
                <span class="eyebrow-pill">{{ content('home.why.eyebrow') }}</span>
                <h2 class="display-2 mt-5 text-ink">{{ content('home.why.heading') }}</h2>
                <p class="mt-4 text-[1.0625rem] leading-relaxed text-muted">{{ content('home.why.description') }}</p>
            </div>

            <div class="mt-11 grid gap-px overflow-hidden rounded-2xl border border-line bg-line sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($focusAreas as $area)
                    <div class="focus-card !rounded-none !border-0">
                        <span class="focus-icon">
                            <x-icon :name="$area->icon" class="h-5 w-5" />
                        </span>
                        <h3 class="mt-5 text-[16.5px] font-bold text-ink">{{ $area->title }}</h3>
                        <p class="mt-2 text-[16px] leading-relaxed text-muted">{{ $area->description }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

        @endif

{{-- About and mandate --}}
    @if (content_enabled('home.sections.about'))
    <section class="section">
        <div class="container-x grid items-center gap-12 lg:grid-cols-12 lg:gap-16">
            <div class="relative lg:col-span-5">
                <div class="overflow-hidden rounded-2xl">
                    <img src="{{ content_image('home.about.image') }}" alt="A Nigerian street and community" class="aspect-[4/5] w-full object-cover" loading="lazy">
                </div>
                <div class="absolute -bottom-6 -right-3 rounded-xl bg-brand-800 px-6 py-5 text-white shadow-lift sm:right-6">
                    <p class="font-display text-[1.8rem] font-extrabold leading-none">{{ $coverage['states'] }}</p>
                    <p class="mt-1.5 text-[9px] font-semibold uppercase tracking-[0.12em] text-white/60">{{ content('home.about.stat_label') }}</p>
                </div>
                <div class="absolute -left-3 top-6 rounded-lg bg-mint-300 px-4 py-3 text-brand-950 shadow-soft sm:-left-6">
                    <p class="text-[9px] font-bold uppercase tracking-[0.1em]">{{ content('home.about.standard_label') }}</p>
                    <p class="mt-0.5 font-display text-[15px] font-extrabold">{{ content('home.about.standard_value') }}</p>
                </div>
            </div>

            <div class="lg:col-span-7">
                <span class="eyebrow-pill">{{ content('home.about.eyebrow') }}</span>
                <h2 class="display-2 mt-4 text-ink">{{ content('home.about.heading') }}</h2>
                <p class="mt-5 text-[1.0625rem] leading-relaxed text-muted">
                    {{ content('home.about.body') }}
                </p>
                @php
                    $aboutPoints = content_lines('home.about.points');
                @endphp
                @if ($aboutPoints)
                    <ul class="mt-6 space-y-3">
                        @foreach ($aboutPoints as $point)
                            <li class="flex items-start gap-3 text-[15px] text-ink/70">
                                <span class="mt-0.5 inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-mint-100 text-brand-800">
                                    <x-icon name="check" class="h-3 w-3" />
                                </span>
                                {{ $point }}
                            </li>
                        @endforeach
                    </ul>
                @endif
                <div class="mt-7 flex flex-wrap items-center gap-3">
                    <a href="{{ route('page.show', 'about') }}" class="btn-primary">
                        {{ content('home.about.cta_label') }}
                        <x-icon name="arrow-right" class="h-4 w-4" />
                    </a>
                    <a href="{{ route('page.show', 'mandate') }}" class="group inline-flex items-center gap-3 rounded-xl bg-navy-900 px-4 py-3 text-white transition hover:bg-navy-700">
                        <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-white/10 text-mint-300">
                            <x-icon name="target" class="h-4 w-4" />
                        </span>
                        <span class="leading-tight">
                            <span class="block text-[9.5px] font-medium uppercase tracking-[0.1em] text-white/45">{{ content('home.about.secondary_eyebrow') }}</span>
                            <span class="mt-0.5 block text-[12px] font-semibold">{{ content('home.about.secondary_label') }}</span>
                        </span>
                        <x-icon name="arrow-right" class="ml-1 h-3.5 w-3.5 text-white/50 transition group-hover:translate-x-0.5 group-hover:text-white" />
                    </a>
                </div>
            </div>
        </div>
    </section>

        @endif

{{-- Green programme band --}}
    @if (content_enabled('home.sections.band'))
    <section class="relative overflow-hidden bg-brand-800 text-white">
        <div class="absolute inset-0 bg-grid opacity-40" aria-hidden="true"></div>
        <div class="absolute -left-24 -top-24 h-80 w-80 rounded-full bg-brand-600/30 blur-3xl" aria-hidden="true"></div>
        <div class="absolute bottom-0 right-0 h-72 w-72 rounded-full bg-mint-400/10 blur-3xl" aria-hidden="true"></div>

        <div class="container-x relative grid items-center gap-10 py-14 lg:grid-cols-12 lg:gap-14 lg:py-16">
            <div class="lg:col-span-6">
                <span class="eyebrow-pill !bg-white/10 !text-mint-300">{{ content('home.band.eyebrow') }}</span>
                <h2 class="display-2 mt-4 text-white">{{ content('home.band.heading') }}</h2>
                <p class="mt-4 max-w-xl text-[1.0625rem] leading-relaxed text-white/65">{{ content('home.band.description') }}</p>
                <div class="mt-6 grid gap-2.5 sm:grid-cols-2">
                    @foreach (content_lines('home.band.points') as $item)
                        <div class="flex items-center gap-2.5 text-[14.5px] text-white/70">
                            <span class="inline-flex h-5 w-5 items-center justify-center rounded-full bg-white/10 text-mint-300"><x-icon name="check" class="h-3 w-3" /></span>
                            {{ $item }}
                        </div>
                    @endforeach
                </div>
                <a href="{{ route('programmes.index') }}" class="btn-white mt-7">
                    {{ content('home.band.cta_label') }}
                    <x-icon name="arrow-right" class="h-4 w-4" />
                </a>
            </div>

            <div class="relative lg:col-span-6">
                <div class="overflow-hidden rounded-2xl border border-white/15 shadow-lift">
                    <img src="{{ content_image('home.band.image') }}" alt="Aerial view of a Nigerian city" class="aspect-[4/3] w-full object-cover" loading="lazy">
                </div>
                <div class="absolute -bottom-5 -left-4 rounded-xl border border-white/15 bg-brand-950/90 px-5 py-4 backdrop-blur sm:left-6">
                    <p class="font-display text-[1.6rem] font-extrabold leading-none text-white">{{ content('home.band.stat_value') }}</p>
                    <p class="mt-1.5 text-[9px] font-semibold uppercase tracking-[0.12em] text-white/50">{{ content('home.band.stat_label') }}</p>
                </div>
            </div>
        </div>
    </section>

        @endif

{{-- Programme areas --}}
    @if (content_enabled('home.sections.programmes'))
    <section class="section">
        <div class="container-x">
            <x-ui.section-heading
                :eyebrow="content('home.programmes.eyebrow')"
                :title="content('home.programmes.title')"
                :description="content('home.programmes.description')"
                :link="route('programmes.index')"
                :link-label="content('home.programmes.link_label')"
            />

            <div class="mt-11 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($programmes as $programme)
                    <div class="reveal">
                        <article class="group relative flex h-full flex-col rounded-xl border border-line bg-white p-6 transition-all duration-300 hover:-translate-y-0.5 hover:border-brand-200 hover:shadow-soft">
                            <div class="flex items-start justify-between">
                                <span class="inline-flex h-11 w-11 items-center justify-center rounded-lg bg-mint-100 text-brand-800 transition group-hover:bg-brand-800 group-hover:text-white">
                                    <x-icon :name="$programme->icon ?: 'map-pin'" class="h-5 w-5" />
                                </span>
                                <span class="font-display text-[11px] font-bold tracking-[0.18em] text-ink/20">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                            </div>
                            <h3 class="mt-5 text-[16.5px] font-bold leading-snug text-ink">
                                <a href="{{ route('programmes.show', $programme) }}" class="after:absolute after:inset-0">{{ $programme->title }}</a>
                            </h3>
                            <p class="mt-2.5 flex-1 text-[15px] leading-relaxed text-muted">{{ excerpt_text($programme->summary, 135) }}</p>
                            <span class="mt-5 inline-flex items-center gap-2 text-[13px] font-semibold text-brand-800">
                                Explore programme
                                <x-icon name="arrow-right" class="h-3.5 w-3.5 transition-transform group-hover:translate-x-0.5" />
                            </span>
                        </article>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

        @endif

{{-- National coverage --}}
    @if (content_enabled('home.sections.coverage'))
    <section class="section relative overflow-hidden bg-mint-50">
        <div class="pointer-events-none absolute inset-0 bg-contour opacity-60" aria-hidden="true"></div>
        <div class="container-x relative grid items-center gap-12 lg:grid-cols-12 lg:gap-16">
            <div class="lg:col-span-5">
                <span class="eyebrow-pill">{{ content('home.coverage.eyebrow') }}</span>
                <h2 class="display-2 mt-4 text-ink">{{ content('home.coverage.heading') }}</h2>
                <p class="mt-4 text-[1.0625rem] leading-relaxed text-muted">{{ content('home.coverage.description') }}</p>

                <div class="mt-7 grid grid-cols-3 gap-3">
                    @foreach ([
                        [content('home.coverage.stat_one_value'), content('home.coverage.stat_one_label')],
                        [content('home.coverage.stat_two_value'), content('home.coverage.stat_two_label')],
                        [$coverage['committees'], content('home.coverage.stat_three_label')],
                    ] as [$value, $label])
                        <div class="rounded-xl border border-line bg-white px-4 py-4">
                            <p class="font-display text-[1.5rem] font-extrabold leading-none text-brand-900">{{ $value }}</p>
                            <p class="mt-1.5 text-[10.5px] font-semibold uppercase leading-snug tracking-[0.08em] text-muted">{{ $label }}</p>
                        </div>
                    @endforeach
                </div>

                <div class="mt-6 flex flex-wrap items-center gap-x-5 gap-y-2.5 text-[11.5px] text-ink/55">
                    @foreach ([
                        content('home.coverage.legend_advanced') => '#004E34',
                        content('home.coverage.legend_implementation') => '#007D53',
                        content('home.coverage.legend_assessment') => '#8FD4B7',
                        content('home.coverage.legend_engagement') => '#CCE9DD',
                    ] as $status => $color)
                        <span class="inline-flex items-center gap-2"><span class="h-2.5 w-2.5 rounded-full" style="background: {{ $color }}"></span>{{ $status }}</span>
                    @endforeach
                </div>

                <p class="mt-4 text-[11.5px] leading-relaxed text-ink/40">{{ content('home.coverage.note') }}</p>

                <a href="{{ route('states.index') }}" class="btn-primary mt-6">
                    {{ content('home.coverage.cta_label') }}
                    <x-icon name="arrow-right" class="h-4 w-4" />
                </a>
            </div>

            <div class="lg:col-span-7">
                <div class="rounded-2xl border border-line bg-white p-5 shadow-soft sm:p-7">
                    @include('partials.nigeria-map', ['states' => $states])
                    <div class="mt-3 flex items-center justify-between border-t border-line pt-3 text-[9.5px] text-ink/35">
                        <span>{{ content('home.coverage.map_caption') }}</span>
                        <span>{{ content('home.coverage.map_attribution') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

        @endif

{{-- Address verification --}}
    @if (content_enabled('home.sections.verification'))
    <section class="section">
        <div class="container-x">
            <div class="relative overflow-hidden rounded-2xl bg-navy-900 px-6 py-9 text-white sm:px-10 lg:px-12 lg:py-11">
                <div class="absolute inset-0 bg-grid opacity-30" aria-hidden="true"></div>
                <div class="absolute -right-20 -top-24 h-72 w-72 rounded-full bg-brand-700/30 blur-3xl" aria-hidden="true"></div>

                <div class="relative grid items-center gap-8 lg:grid-cols-2 lg:gap-12">
                    <div>
                        <span class="eyebrow-pill !bg-white/10 !text-mint-300">{{ content('home.verify.eyebrow') }}</span>
                        <h2 class="display-2 mt-4 text-white">{{ content('home.verify.heading') }}</h2>
                        <p class="mt-4 max-w-xl text-[15px] leading-relaxed text-white/60">{{ content('home.verify.description') }}</p>
                        <div class="mt-5 flex flex-wrap items-center gap-x-6 gap-y-2 text-[11.5px] text-white/40">
                            <span class="inline-flex items-center gap-2"><x-icon name="check-circle" class="h-3.5 w-3.5 text-mint-300" /> {{ content('home.verify.trust_one') }}</span>
                            <span class="inline-flex items-center gap-2"><x-icon name="lock" class="h-3.5 w-3.5 text-mint-300" /> {{ content('home.verify.trust_two') }}</span>
                            <span class="inline-flex items-center gap-2"><x-icon name="map-pin" class="h-3.5 w-3.5 text-mint-300" /> {{ content('home.verify.trust_three') }}</span>
                        </div>
                    </div>

                    <div class="rounded-xl bg-white p-5 text-ink shadow-lift sm:p-6">
                        <form action="{{ route('address.lookup') }}" method="GET">
                            <label for="home-address-search" class="text-[11px] font-bold uppercase tracking-[0.12em] text-ink/45">{{ content('home.verify.form_label') }}</label>
                            <div class="mt-2 flex flex-col gap-2 sm:flex-row">
                                <div class="flex flex-1 items-center gap-2 rounded-lg border border-line px-3.5 py-2.5 focus-within:border-brand-600">
                                    <x-icon name="search" class="h-4 w-4 shrink-0 text-ink/35" />
                                    <input id="home-address-search" type="search" name="q" placeholder="{{ content('home.verify.placeholder') }}" class="w-full bg-transparent text-[14px] focus:outline-none" aria-label="Search the address register">
                                </div>
                                <button type="submit" class="btn-primary !px-4 !py-2.5 !text-[12px]">{{ content('home.verify.submit_label') }}</button>
                            </div>
                        </form>
                        <div class="mt-4 flex items-center justify-between gap-2 rounded-lg bg-mint-50 px-4 py-3">
                            <div>
                                <p class="text-[9px] font-bold uppercase tracking-[0.12em] text-ink/40">{{ content('home.verify.sample_label') }}</p>
                                <p class="mt-0.5 font-mono text-[14px] font-bold text-brand-900">{{ content('global.sample_code') }}</p>
                            </div>
                            <a href="{{ route('address.lookup', ['q' => content('global.sample_code')]) }}" class="text-[12px] font-semibold text-brand-700 hover:text-brand-900">{{ content('home.verify.view_label') }}</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

        @endif

{{-- News --}}
    @if (content_enabled('home.sections.news'))
    <section class="section pt-4">
        <div class="container-x">
            <x-ui.section-heading
                :eyebrow="content('home.news.eyebrow')"
                :title="content('home.news.title')"
                :description="content('home.news.description')"
                :link="route('news.index')"
                :link-label="content('home.news.link_label')"
            />

            @if ($featuredPost)
                <div class="mt-10 grid gap-8 lg:grid-cols-12">
                    <div class="reveal lg:col-span-7">
                        <x-news-card :post="$featuredPost" :featured="true" />
                    </div>
                    <div class="reveal flex flex-col justify-between gap-5 lg:col-span-5">
                        @foreach ($latestPosts as $post)
                            <x-news-card :post="$post" />
                        @endforeach
                        <a href="{{ route('news.index') }}" class="inline-flex items-center justify-between rounded-xl bg-mint-50 px-5 py-4 text-[14.5px] font-semibold text-brand-800 transition hover:bg-mint-100">
                            {{ content('home.news.view_all_label') }}
                            <x-icon name="arrow-right" class="h-4 w-4" />
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </section>

        @endif

{{-- Publications --}}
    @if (content_enabled('home.sections.publications'))
    <section class="section bg-mint-50">
        <div class="container-x grid min-w-0 gap-10 lg:grid-cols-12 lg:gap-16">
            <div class="min-w-0 lg:col-span-5">
                <span class="eyebrow-pill">{{ content('home.publications.eyebrow') }}</span>
                <h2 class="display-2 mt-4 text-ink">{{ content('home.publications.title') }}</h2>
                <p class="mt-4 text-[1.0625rem] leading-relaxed text-muted">{{ content('home.publications.description') }}</p>
                <div class="mt-6 rounded-xl border border-line bg-white p-5">
                    <div class="flex items-start gap-4">
                        <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-mint-100 text-brand-800">
                            <x-icon name="file-check" class="h-5 w-5" />
                        </span>
                        <div>
                            <p class="text-[15px] font-bold text-ink">{{ content('home.publications.callout_title') }}</p>
                            <p class="mt-1 text-[14.5px] leading-relaxed text-muted">{{ content('home.publications.callout_body') }}</p>
                            <a href="{{ route('publications.index') }}" class="link-arrow mt-2.5 text-[13px]">
                                {{ content('home.publications.callout_link') }}
                                <x-icon name="arrow-right" class="h-3.5 w-3.5" />
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="reveal grid min-w-0 content-start gap-2.5 lg:col-span-7">
                @foreach ($publications as $publication)
                    <x-publication-row :publication="$publication" />
                @endforeach
                <a href="{{ route('publications.index') }}" class="mt-1 inline-flex items-center justify-center gap-2 rounded-xl border border-line bg-white py-3.5 text-[12px] font-semibold text-brand-800 transition hover:border-brand-200 hover:bg-mint-50">
                    {{ content('home.publications.browse_label') }}
                    <x-icon name="arrow-right" class="h-3.5 w-3.5" />
                </a>
            </div>
        </div>
    </section>

        @endif

{{-- Stakeholder CTA --}}
    @if (content_enabled('home.sections.cta'))
    <section class="section">
        <div class="container-x">
            <div class="relative overflow-hidden rounded-2xl bg-brand-950 px-6 py-10 text-white sm:px-10 lg:px-14 lg:py-14">
                <div class="absolute inset-0 bg-grid opacity-30" aria-hidden="true"></div>
                <div class="absolute -right-24 -bottom-24 h-80 w-80 rounded-full bg-brand-700/30 blur-3xl" aria-hidden="true"></div>
                <div class="relative max-w-3xl">
                    <span class="eyebrow-pill !bg-white/10 !text-mint-300">{{ content('home.cta.eyebrow') }}</span>
                    <h2 class="display-2 mt-4 text-white">{{ content('home.cta.heading') }}</h2>
                    <p class="mt-4 text-[1.0625rem] leading-relaxed text-white/60">{{ content('home.cta.description') }}</p>
                    <div class="mt-7 flex flex-wrap gap-3">
                        <a href="{{ route('contact.show', ['category' => 'Partnership opportunities']) }}" class="btn-mint">
                            {{ content('home.cta.primary_label') }}
                            <x-icon name="arrow-right" class="h-4 w-4" />
                        </a>
                        <a href="{{ route('contact.show') }}" class="btn-ghost-light">{{ content('home.cta.secondary_label') }}</a>
                        <a href="{{ route('page.show', 'stakeholders') }}" class="inline-flex items-center gap-2 px-2 py-3 text-[14.5px] font-semibold text-white/70 transition hover:text-white">
                            {{ content('home.cta.tertiary_label') }}
                            <x-icon name="arrow-up-right" class="h-4 w-4" />
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

        @endif

{{-- Partners --}}
    @if (content_enabled('home.sections.partners'))
    <section class="border-t border-line bg-white py-12">
        <div class="container-x">
            <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-brand-700">{{ content('home.partners.heading') }}</p>
                <p class="text-[10.5px] text-ink/40">{{ content('home.partners.subheading') }}</p>
            </div>
            <div class="mt-6 grid grid-cols-2 gap-px overflow-hidden rounded-xl border border-line bg-line sm:grid-cols-3 lg:grid-cols-5">
                @foreach ($partners as $partner)
                    <div class="flex min-h-[88px] flex-col items-center justify-center gap-1.5 bg-white px-3 py-4 text-center transition-colors hover:bg-mint-50" title="{{ $partner->name }}">
                        @if ($partner->logo)
                            <img src="{{ media_url($partner->logo) }}" alt="{{ $partner->name }}" class="h-9 max-w-[120px] object-contain" loading="lazy">
                        @else
                            <span class="font-display text-[13px] font-extrabold tracking-[0.04em] text-brand-900">{{ $partner->acronym ?: $partner->name }}</span>
                        @endif
                        <span class="line-clamp-2 text-[9px] leading-relaxed text-ink/40">{{ $partner->name }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

@endsection
