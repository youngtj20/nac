@extends('layouts.app')

@section('title', content('seo.leadership.title'))
@section('meta_description', content('seo.leadership.description'))

@section('content')
    <x-ui.page-hero
        :eyebrow="content('page.leadership.eyebrow')"
        :title="content('page.leadership.title')"
        :subtitle="content('page.leadership.subtitle')"
        :image="content_image('page.leadership.image')"
        :breadcrumbs="['About' => route('page.show', 'about'), 'Leadership' => null]"
    />

    <section class="section">
        <div class="container-x">
            <div class="grid gap-8 lg:grid-cols-12 lg:gap-14">
                <div class="lg:col-span-5">
                    <span class="eyebrow-pill">{{ content('leadership.intro_eyebrow') }}</span>
                    <h2 class="display-2 mt-4 text-ink">{{ content('leadership.intro_heading') }}</h2>
                    <p class="mt-4 text-[1.0625rem] leading-relaxed text-muted">{{ content('leadership.intro_body') }}</p>
                    <div class="nac-callout mt-5">
                        <p><strong>Profile note.</strong> {{ content('leadership.note') }}</p>
                    </div>
                </div>
                <div class="lg:col-span-7">
                    <div class="grid gap-3 sm:grid-cols-3">
                        @foreach ([
                            ['users', content('leadership.card_one_title'), content('leadership.card_one_text')],
                            ['network', content('leadership.card_two_title'), content('leadership.card_two_text')],
                            ['building', content('leadership.card_three_title'), content('leadership.card_three_text')],
                        ] as [$icon, $title, $text])
                            <div class="rounded-xl border border-line bg-white p-4">
                                <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-mint-100 text-brand-800"><x-icon :name="$icon" class="h-4 w-4" /></span>
                                <p class="mt-3 text-[12.5px] font-bold text-ink">{{ $title }}</p>
                                <p class="mt-1 text-[12px] leading-relaxed text-muted">{{ $text }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="mt-12 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($leaders as $leader)
                    <article class="group rounded-xl border border-line bg-white p-6 transition-all duration-300 hover:-translate-y-0.5 hover:shadow-soft">
                        <div class="flex items-center gap-4">
                            @if ($leader->photo)
                                <img src="{{ media_url($leader->photo) }}" alt="{{ $leader->name }}" class="h-14 w-14 shrink-0 rounded-full object-cover ring-4 ring-mint-100" loading="lazy">
                            @else
                                <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-full bg-brand-800 font-display text-[1rem] font-extrabold text-white ring-4 ring-mint-100">{{ initials($leader->name) }}</div>
                            @endif
                            <div class="min-w-0">
                                <h3 class="text-[15px] font-bold leading-snug text-ink">{{ $leader->name }}</h3>
                                <p class="mt-0.5 text-[12px] leading-relaxed text-muted">{{ $leader->position }}</p>
                            </div>
                        </div>
                        @if ($leader->organisation)
                            <p class="mt-4 text-[11px] font-semibold uppercase tracking-[0.08em] text-brand-700">{{ $leader->organisation }}</p>
                        @endif
                        <p class="mt-2 text-[14px] leading-relaxed text-muted">{{ $leader->bio }}</p>
                        @if ($leader->email)
                            <a href="mailto:{{ $leader->email }}" class="mt-3 inline-flex items-center gap-1.5 text-[12px] font-semibold text-brand-700 hover:text-brand-900">
                                <x-icon name="mail" class="h-3.5 w-3.5" />
                                {{ $leader->email }}
                            </a>
                        @endif
                    </article>
                @endforeach
            </div>

            <div class="mt-10 flex flex-col gap-5 rounded-xl border border-line bg-mint-50 p-6 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-start gap-4">
                    <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-white text-brand-800 shadow-soft"><x-icon name="shield" class="h-5 w-5" /></span>
                    <div>
                        <p class="text-[14px] font-bold text-ink">{{ content('leadership.governance_heading') }}</p>
                        <p class="mt-1 text-[12.5px] text-muted">{{ content('leadership.governance_body') }}</p>
                    </div>
                </div>
                <a href="{{ route('page.show', 'governance') }}" class="btn-outline btn-sm self-start">{{ content('leadership.governance_cta') }}</a>
            </div>
        </div>
    </section>
@endsection
