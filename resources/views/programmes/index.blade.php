@extends('layouts.app')

@section('title', 'Programmes')
@section('meta_description', 'Explore the six programme areas through which the National Addressing Council is delivering Nigeria\'s National Addressing System.')

@section('content')
    <x-ui.page-hero
        :eyebrow="content('page.programmes.eyebrow')"
        :title="content('page.programmes.title')"
        :subtitle="content('page.programmes.subtitle')"
        :image="content_image('page.programmes.image')"
        :breadcrumbs="['Programmes' => null]"
    />

    <section class="section">
        <div class="container-x">
            <div class="grid gap-6 lg:grid-cols-2">
                @foreach ($programmes as $programme)
                    <article class="group reveal flex flex-col overflow-hidden rounded-2xl border border-line bg-white transition-all duration-300 hover:-translate-y-1 hover:shadow-lift">
                        <a href="{{ route('programmes.show', $programme) }}" class="relative block aspect-[16/8] overflow-hidden bg-brand-50">
                            <img src="{{ media_url($programme->image, asset('images/placeholder.svg')) }}" alt="{{ $programme->title }}" class="h-full w-full object-cover transition duration-700 group-hover:scale-[1.04]" loading="lazy">
                            <span class="absolute left-5 top-5 inline-flex h-10 w-10 items-center justify-center rounded-lg bg-white/95 text-brand-800 shadow-soft">
                                <x-icon :name="$programme->icon ?: 'map-pin'" class="h-5 w-5" />
                            </span>
                            <span class="absolute right-5 top-5 rounded-full bg-brand-950/70 px-3 py-1.5 font-display text-[10px] font-semibold tracking-[0.18em] text-white/80 backdrop-blur">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        </a>
                        <div class="flex flex-1 flex-col p-7">
                            <p class="text-[11.5px] font-semibold uppercase tracking-[0.14em] text-brand-600">{{ $programme->tagline }}</p>
                            <h2 class="mt-2.5 font-display text-[1.25rem] font-semibold leading-snug text-brand-950">
                                <a href="{{ route('programmes.show', $programme) }}" class="transition-colors group-hover:text-brand-700">{{ $programme->title }}</a>
                            </h2>
                            <p class="mt-3 flex-1 text-[15px] leading-relaxed text-ink/55">{{ excerpt_text($programme->summary, 190) }}</p>
                            <span class="mt-5 inline-flex items-center gap-2 text-[13px] font-semibold text-brand-700">
                                Explore programme
                                <x-icon name="arrow-right" class="h-3.5 w-3.5 transition-transform group-hover:translate-x-1" />
                            </span>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section border-t border-line bg-ivory">
        <div class="container-x">
            <x-ui.section-heading :eyebrow="content('programmes.approach_eyebrow')" :title="content('programmes.approach_heading')" :description="content('programmes.approach_description')" center />

            <div class="mt-12 grid gap-5 md:grid-cols-3">
                @foreach ([
                    ['01', 'Set the standards', 'We publish the rules for street naming, property numbering and address data so that every institution works from the same foundation.', 'book'],
                    ['02', 'Build the register', 'We work with states and local governments to capture, validate and maintain records for every street and property.', 'database'],
                    ['03', 'Verify and connect', 'We provide a secure verification service that allows institutions to confirm addresses with confidence.', 'check-badge'],
                ] as [$number, $title, $text, $icon])
                    <div class="rounded-2xl border border-line bg-white p-7">
                        <div class="flex items-center justify-between">
                            <span class="icon-tile"><x-icon :name="$icon" class="h-5 w-5" /></span>
                            <span class="font-display text-[13px] font-semibold tracking-[0.18em] text-ink/20">{{ $number }}</span>
                        </div>
                        <h3 class="mt-6 font-display text-[1.05rem] font-semibold text-brand-950">{{ $title }}</h3>
                        <p class="mt-2.5 text-[14px] leading-relaxed text-ink/55">{{ $text }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
