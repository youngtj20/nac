@extends('layouts.app')

@section('title', content('page.council_members.title'))
@section('meta_description', content('page.council_members.subtitle'))

@section('content')
    @php
        $cardSize = setting('council_card_size', 'standard');
        $gridClass = match ($cardSize) {
            'compact' => 'sm:grid-cols-2 lg:grid-cols-4',
            'large' => 'sm:grid-cols-2 lg:grid-cols-2',
            default => 'sm:grid-cols-2 lg:grid-cols-3',
        };
        $imageClass = $cardSize === 'compact' ? 'aspect-square' : 'aspect-[4/5]';
        $cardPadding = $cardSize === 'compact' ? 'p-4' : 'p-5 sm:p-6';
        $nameClass = $cardSize === 'compact' ? 'text-[1.02rem]' : 'text-[1.15rem]';
        $bioLines = $cardSize === 'compact' ? 'line-clamp-2' : 'line-clamp-3';
    @endphp

    <x-ui.page-hero
        :eyebrow="content('page.council_members.eyebrow')"
        :title="content('page.council_members.title')"
        :subtitle="content('page.council_members.subtitle')"
        :image="content_image('page.council_members.image')"
        :breadcrumbs="['About' => route('page.show', 'about'), 'Council members' => null]"
    />

    <section class="section">
        <div class="container-x">
            @if ($members->isEmpty())
                <div class="mx-auto max-w-2xl rounded-2xl border border-dashed border-line bg-mint-50 px-6 py-16 text-center">
                    <span class="mx-auto inline-flex h-14 w-14 items-center justify-center rounded-full bg-white text-brand-700 shadow-soft">
                        <x-icon name="users" class="h-6 w-6" />
                    </span>
                    <h2 class="mt-5 font-display text-xl font-extrabold text-brand-950">{{ content('council_members.empty_heading') }}</h2>
                    <p class="mx-auto mt-2 max-w-lg text-[15px] leading-relaxed text-muted">{{ content('council_members.empty_body') }}</p>
                    <a href="{{ route('contact.show') }}" class="btn-primary mt-6">{{ content('council_members.empty_cta') }}</a>
                </div>
            @else
                <div class="grid gap-5 {{ $gridClass }}">
                    @foreach ($members as $member)
                        <article class="group relative flex h-full flex-col overflow-hidden rounded-2xl border-2 border-brand-300 bg-white shadow-soft transition-all duration-300 hover:-translate-y-0.5 hover:border-brand-500 hover:shadow-lift">
                            <div class="relative {{ $imageClass }} overflow-hidden bg-brand-950">
                                @if ($member->photo)
                                    <img src="{{ media_url($member->photo) }}" alt="{{ $member->name }}" class="h-full w-full object-cover transition duration-700 group-hover:scale-[1.03]" loading="lazy">
                                @else
                                    <div class="flex h-full w-full flex-col items-center justify-center bg-brand-950 text-white">
                                        <span class="flex h-20 w-20 items-center justify-center rounded-full border border-white/10 bg-white/10 font-display text-[1.7rem] font-extrabold text-mint-300">{{ initials($member->name) }}</span>
                                        <span class="mt-4 text-[9px] font-semibold uppercase tracking-[0.16em] text-white/35">National Addressing Council</span>
                                    </div>
                                @endif
                                <div class="absolute inset-0 bg-gradient-to-t from-brand-950/55 via-transparent to-transparent opacity-80"></div>
                                <span class="absolute left-3.5 top-3.5 inline-flex items-center gap-1.5 rounded-full border border-white/20 bg-white/90 px-2.5 py-1 text-[9px] font-bold uppercase tracking-[0.1em] text-brand-800 shadow-sm backdrop-blur">
                                    <span class="h-1.5 w-1.5 rounded-full bg-brand-600"></span>
                                    Council member
                                </span>
                            </div>

                            <div class="flex flex-1 flex-col {{ $cardPadding }}">
                                <h2 class="font-display {{ $nameClass }} font-extrabold leading-snug text-brand-950">{{ $member->name }}</h2>
                                <p class="mt-1.5 text-[13px] font-semibold leading-relaxed text-brand-700">{{ $member->position }}</p>

                                @if ($member->organisation)
                                    <span class="mt-3 inline-flex w-fit items-center gap-1.5 rounded-full bg-mint-50 px-2.5 py-1 text-[10.5px] font-medium leading-relaxed text-brand-800">
                                        <x-icon name="building" class="h-3 w-3 shrink-0" />
                                        {{ $member->organisation }}
                                    </span>
                                @endif

                                @if ($member->bio)
                                    <p class="mt-3 {{ $bioLines }} text-[13px] leading-relaxed text-muted">{{ $member->bio }}</p>
                                @endif

                                @if ($member->email)
                                    <a href="mailto:{{ $member->email }}" class="mt-auto inline-flex items-center gap-1.5 pt-4 text-[11.5px] font-semibold text-brand-700 transition hover:text-brand-900">
                                        <x-icon name="mail" class="h-3.5 w-3.5" />
                                        Contact member
                                    </a>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endsection
