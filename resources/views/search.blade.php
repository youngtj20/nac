@extends('layouts.app')

@section('title', 'Search')
@section('meta_description', 'Search the National Addressing Council website for news, programmes, pages and publications.')

@section('content')
    <x-ui.page-hero
        :eyebrow="content('page.search.eyebrow')"
        title="{{ $term !== '' ? 'Search results' : 'Search the Council' }}"
        subtitle="{{ $term !== '' ? 'Results for “'.$term.'” across news, programmes, pages and publications.' : 'Find news, programmes, policies, publications and information from across the Council.' }}"
        :breadcrumbs="['Search' => null]"
    />

    <section class="section">
        <div class="container-x">
            <div class="mx-auto max-w-3xl">
                <form action="{{ route('search.index') }}" method="GET" class="flex flex-col gap-2 rounded-2xl border border-line bg-white p-3 shadow-soft sm:flex-row sm:items-center">
                    <div class="flex flex-1 items-center gap-3 px-3 py-2">
                        <x-icon name="search" class="h-5 w-5 shrink-0 text-brand-500" />
                        <input type="search" name="q" value="{{ $term }}" placeholder="Search news, programmes, publications..." class="w-full bg-transparent text-[15px] focus:outline-none" aria-label="Search" autofocus>
                    </div>
                    <button type="submit" class="btn-primary shrink-0 !py-3">Search</button>
                </form>
            </div>

            @if ($term !== '')
                <div class="mt-10 flex flex-wrap items-center gap-2.5">
                    <span class="text-[12px] font-semibold uppercase tracking-[0.12em] text-ink/40">Results</span>
                    @foreach (['news' => 'News', 'pages' => 'Pages', 'programmes' => 'Programmes', 'publications' => 'Publications', 'states' => 'States'] as $key => $label)
                        <span class="rounded-full border border-line bg-white px-3 py-1.5 text-[12px] font-medium text-ink/55">{{ $label }} <span class="ml-1 font-semibold text-brand-700">{{ $counts[$key] }}</span></span>
                    @endforeach
                </div>

                @if ($results->isEmpty())
                    <div class="mt-10 rounded-2xl border border-dashed border-line px-6 py-16 text-center">
                        <span class="mx-auto inline-flex h-12 w-12 items-center justify-center rounded-full bg-ivory text-ink/25"><x-icon name="search" class="h-6 w-6" /></span>
                        <h2 class="mt-5 font-display text-lg font-semibold text-brand-950">No results found</h2>
                        <p class="mx-auto mt-2 max-w-md text-[14px] leading-relaxed text-ink/50">Try a broader term, check the spelling, or browse the sections below.</p>
                        <div class="mt-6 flex flex-wrap justify-center gap-2">
                            @foreach ([['News', route('news.index')], ['Programmes', route('programmes.index')], ['Publications', route('publications.index')], ['FAQs', route('faqs.index')]] as [$label, $url])
                                <a href="{{ $url }}" class="rounded-full border border-line bg-white px-4 py-2 text-[13px] font-semibold text-brand-700 transition hover:border-brand-300">{{ $label }}</a>
                            @endforeach
                        </div>
                    </div>
                @else
                    <div class="mt-6 divide-y divide-line rounded-2xl border border-line bg-white">
                        @foreach ($results as $result)
                            <a href="{{ $result['url'] }}" class="group flex items-start gap-5 p-6 transition hover:bg-brand-50/40">
                                <span class="mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-brand-50 text-brand-700">
                                    <x-icon :name="match ($result['type']) { 'News' => 'newspaper', 'Programme' => 'layers', 'Publication' => 'document', 'State' => 'map', default => 'file-check' }" class="h-5 w-5" />
                                </span>
                                <span class="min-w-0 flex-1">
                                    <span class="flex flex-wrap items-center gap-2.5">
                                        <span class="text-[10.5px] font-semibold uppercase tracking-[0.14em] text-brand-600">{{ $result['type'] }}</span>
                                        @if ($result['meta'])
                                            <span class="h-1 w-1 rounded-full bg-mint-400"></span>
                                            <span class="text-[11.5px] text-ink/40">{{ $result['meta'] }}</span>
                                        @endif
                                    </span>
                                    <span class="mt-1.5 block font-display text-[15px] font-semibold text-brand-950 group-hover:text-brand-700">{{ $result['title'] }}</span>
                                    <span class="mt-1.5 block text-[14px] leading-relaxed text-ink/50">{{ $result['excerpt'] }}</span>
                                </span>
                                <x-icon name="arrow-up-right" class="mt-1 h-4 w-4 shrink-0 text-ink/25 transition group-hover:text-brand-600" />
                            </a>
                        @endforeach
                    </div>
                @endif
            @else
                <div class="mx-auto mt-14 max-w-4xl">
                    <p class="text-center text-[12px] font-semibold uppercase tracking-[0.16em] text-ink/35">Popular searches</p>
                    <div class="mt-4 flex flex-wrap justify-center gap-2.5">
                        @foreach (['Address code', 'Street naming', 'Publications', 'Latest news', 'FAQs', 'Verification'] as $suggestion)
                            <a href="{{ route('search.index', ['q' => $suggestion]) }}" class="rounded-full border border-line bg-white px-4 py-2 text-[14px] text-ink/60 transition hover:border-brand-300 hover:text-brand-800">{{ $suggestion }}</a>
                        @endforeach
                    </div>

                    <div class="mt-12 grid gap-4 sm:grid-cols-3">
                        @foreach ([
                            ['map-pin', 'Address verification', 'Search the National Addressing Database pilot.', route('address.lookup')],
                            ['newspaper', 'News & media', 'Announcements and programme updates.', route('news.index')],
                            ['document', 'Publications', 'Download policies, standards and reports.', route('publications.index')],
                        ] as [$icon, $title, $text, $url])
                            <a href="{{ $url }}" class="group rounded-2xl border border-line bg-white p-6 transition hover:-translate-y-0.5 hover:border-brand-200 hover:shadow-soft">
                                <span class="icon-tile"><x-icon :name="$icon" class="h-5 w-5" /></span>
                                <span class="mt-4 block font-display text-[15px] font-semibold text-brand-950">{{ $title }}</span>
                                <span class="mt-1.5 block text-[13px] leading-relaxed text-ink/50">{{ $text }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection
