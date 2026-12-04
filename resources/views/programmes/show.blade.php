@extends('layouts.app')

@section('title', $programme->title)
@section('meta_description', excerpt_text($programme->summary, 155))

@section('content')
    <x-ui.page-hero
        :eyebrow="content('page.programme_profile.eyebrow')"
        :title="$programme->title"
        :subtitle="$programme->tagline"
        :image="media_url($programme->image)"
        :breadcrumbs="['Programmes' => route('programmes.index'), $programme->title => null]"
    />

    <section class="section">
        <div class="container-x grid gap-12 lg:grid-cols-12 lg:gap-16">
            <article class="lg:col-span-8">
                <div class="mb-8 flex items-start gap-4 rounded-xl border border-line bg-mint-50 p-5">
                    <span class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-lg bg-white text-brand-800 shadow-soft">
                        <x-icon :name="$programme->icon ?: 'map-pin'" class="h-5 w-5" />
                    </span>
                    <p class="text-[15px] leading-relaxed text-ink/70">{{ $programme->summary }}</p>
                </div>

                <div class="prose-nac">
                    {!! safe_html($programme->body) !!}
                </div>

                <div class="mt-12 grid gap-3 sm:grid-cols-2">
                    <a href="{{ route('contact.show') }}" class="flex items-center justify-between gap-4 rounded-xl border border-line bg-white px-5 py-4 transition hover:border-brand-200 hover:bg-brand-50/50">
                        <span>
                            <span class="block text-[14px] font-semibold text-brand-950">{{ content('programme.sidebar_talk_title') }}</span>
                            <span class="mt-1 block text-[12.5px] text-ink/45">{{ content('programme.sidebar_talk_text') }}</span>
                        </span>
                        <x-icon name="arrow-up-right" class="h-4 w-4 shrink-0 text-brand-600" />
                    </a>
                    <a href="{{ route('publications.index') }}" class="flex items-center justify-between gap-4 rounded-xl border border-line bg-white px-5 py-4 transition hover:border-brand-200 hover:bg-brand-50/50">
                        <span>
                            <span class="block text-[14px] font-semibold text-brand-950">{{ content('programme.sidebar_publications_title') }}</span>
                            <span class="mt-1 block text-[12.5px] text-ink/45">{{ content('programme.sidebar_publications_text') }}</span>
                        </span>
                        <x-icon name="arrow-up-right" class="h-4 w-4 shrink-0 text-brand-600" />
                    </a>
                </div>
            </article>

            <aside class="space-y-6 lg:col-span-4">
                <div class="rounded-2xl border border-line bg-white p-6">
                        <p class="text-[12px] font-semibold uppercase tracking-[0.16em] text-brand-600">{{ content('programme.sidebar_other_heading') }}</p>
                    <ul class="mt-4 space-y-1">
                        @foreach ($others as $other)
                            <li>
                                <a href="{{ route('programmes.show', $other) }}" class="group flex items-start gap-3 rounded-lg px-2 py-2.5 transition hover:bg-brand-50">
                                    <span class="mt-0.5 inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-brand-50 text-brand-700 group-hover:bg-white">
                                        <x-icon :name="$other->icon ?: 'map-pin'" class="h-4 w-4" />
                                    </span>
                                    <span class="text-[14px] font-medium leading-snug text-ink/70 group-hover:text-brand-800">{{ $other->title }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="relative overflow-hidden rounded-2xl bg-brand-900 p-6 text-white">
                    <div class="absolute inset-0 bg-grid opacity-50" aria-hidden="true"></div>
                    <div class="relative">
                        <span class="inline-flex h-10 w-10 items-center justify-center rounded-lg bg-white/10 text-mint-300"><x-icon name="map-pin" class="h-5 w-5" /></span>
                        <h3 class="mt-4 font-display text-[1.05rem] font-semibold">{{ content('programme.sidebar_verify_title') }}</h3>
                        <p class="mt-2 text-[14px] leading-relaxed text-white/55">{{ content('programme.sidebar_verify_text') }}</p>
                        <a href="{{ route('address.lookup') }}" class="mt-4 inline-flex items-center gap-2 text-[13px] font-semibold text-mint-300">
                            {{ content('programme.sidebar_verify_cta') }}
                            <x-icon name="arrow-right" class="h-3.5 w-3.5" />
                        </a>
                    </div>
                </div>
            </aside>
        </div>
    </section>
@endsection
