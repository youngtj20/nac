@extends('layouts.app')

@section('title', 'Address Verification')
@section('meta_description', 'Search the National Addressing Database pilot by digital address reference, street, area, LGA or state.')

@section('content')
    <x-ui.page-hero
        :eyebrow="content('page.address.eyebrow')"
        :title="content('page.address.title')"
        :subtitle="content('page.address.subtitle')"
        :image="content_image('page.address.image')"
        :breadcrumbs="['Address verification' => null]"
    />

    <section class="relative z-10 -mt-8">
        <div class="container-x">
            <div class="mx-auto max-w-3xl rounded-xl border border-line bg-white p-3 shadow-lift">
                <form action="{{ route('address.lookup') }}" method="GET" class="flex flex-col gap-2 sm:flex-row sm:items-center">
                    <div class="flex flex-1 items-center gap-3 px-3 py-2">
                        <x-icon name="search" class="h-5 w-5 shrink-0 text-brand-600" />
                        <input type="search" name="q" value="{{ $term }}" placeholder="{{ content('address.search_placeholder') }}" class="w-full bg-transparent text-[15px] text-ink placeholder:text-ink/35 focus:outline-none" aria-label="Search the address register" autofocus>
                    </div>
                    <button type="submit" class="btn-primary shrink-0 !py-3">{{ content('address.search_button') }}</button>
                </form>
            </div>
            <div class="mt-2.5 flex flex-wrap items-center justify-center gap-x-3.5 gap-y-2 text-[12px] text-ink/45">
                <span>{{ number_format($total) }} records in the pilot register</span>
                <span class="h-1 w-1 rounded-full bg-mint-400"></span>
                <span>{{ $states->count() }} states represented</span>
                <span class="h-1 w-1 rounded-full bg-mint-400"></span>
                <span class="inline-flex items-center gap-1.5"><span class="badge bg-mint-100 text-brand-800">Pilot</span> demonstration data</span>
            </div>
        </div>
    </section>

    <section class="section pt-12">
        <div class="container-x">
            @if ($results !== null)
                <div class="flex flex-col gap-3 border-b border-line pb-5 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h2 class="display-3 text-ink">Search results</h2>
                        <p class="mt-1.5 text-[13px] text-muted">
                            @if ($results->total() > 0)
                                {{ number_format($results->total()) }} {{ Str::plural('record', $results->total()) }} found for &ldquo;{{ $term }}&rdquo;
                            @else
                                No records found for &ldquo;{{ $term }}&rdquo;
                            @endif
                        </p>
                    </div>
                    <a href="{{ route('address.lookup') }}" class="text-[13px] font-semibold text-brand-800 hover:text-brand-950">Clear search</a>
                </div>

                @if ($results->isEmpty())
                    <div class="mt-9 rounded-xl border border-dashed border-line bg-mint-50 px-6 py-14 text-center">
                        <span class="mx-auto inline-flex h-12 w-12 items-center justify-center rounded-full bg-white text-ink/25 shadow-soft"><x-icon name="map-pin" class="h-6 w-6" /></span>
                        <h3 class="mt-4 font-display text-lg font-extrabold text-ink">{{ content('address.no_results_heading') }}</h3>
                        <p class="mx-auto mt-2 max-w-md text-[14px] leading-relaxed text-muted">{{ content('address.no_results_body') }}</p>
                        <div class="mt-5 flex flex-wrap justify-center gap-2.5">
                            <a href="{{ route('contact.show', ['category' => 'Data access and verification']) }}" class="btn-primary btn-sm">{{ content('address.report_label') }}</a>
                            <a href="{{ route('page.show', 'address-standards') }}" class="btn-outline btn-sm">{{ content('address.standards_label') }}</a>
                        </div>
                    </div>
                @else
                    <div class="mt-7 grid gap-3.5 md:grid-cols-2">
                        @foreach ($results as $result)
                            <div class="rounded-xl border border-line bg-white p-5 transition hover:border-brand-200 hover:shadow-soft">
                                <div class="flex items-start justify-between gap-4">
                                    <div>
                                        <p class="text-[9px] font-bold uppercase tracking-[0.12em] text-ink/40">Digital address reference</p>
                                        <span class="mt-1 inline-flex items-center gap-2 rounded-md bg-mint-50 px-2.5 py-1.5 font-mono text-[14px] font-bold tracking-[0.02em] text-brand-900">
                                            {{ $result->code }}
                                        </span>
                                    </div>
                                    <button type="button" data-copy="{{ $result->code }}" class="rounded-md border border-line px-2.5 py-1.5 text-[11px] font-semibold text-ink/50 transition hover:border-brand-500 hover:text-brand-700">Copy</button>
                                </div>
                                <p class="mt-3.5 text-[15px] font-bold text-ink">{{ $result->street ?: $result->area }}</p>
                                <p class="mt-1 text-[13px] text-muted">{{ $result->area }}{{ $result->ward ? ', '.$result->ward : '' }}</p>
                                <div class="mt-3.5 flex flex-wrap gap-1.5">
                                    <span class="badge bg-mint-50 text-brand-800">{{ $result->lga }}</span>
                                    <span class="badge bg-mint-50 text-brand-800">{{ $result->state }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="pagination-wrap mt-9">
                        {{ $results->links() }}
                    </div>
                @endif
            @else
                <div class="grid gap-10 lg:grid-cols-12 lg:gap-14">
                    <div class="lg:col-span-8">
                        <span class="eyebrow-pill">{{ content('address.how_eyebrow') }}</span>
                        <h2 class="display-2 mt-4 text-ink">{{ content('address.how_heading') }}</h2>
                        <p class="mt-4 max-w-2xl text-[15px] leading-relaxed text-muted">{{ content('address.how_intro') }}</p>

                        <div class="mt-7 overflow-hidden rounded-xl border border-line">
                            <div class="grid grid-cols-4 divide-x divide-white/10 bg-brand-950 text-center text-white">
                                @foreach ([['NG', 'Country'], ['FC', 'State'], ['AMAC', 'LGA'], ['4K7Q', 'Location']] as [$part, $label])
                                    <div class="px-2 py-5">
                                        <p class="font-display text-lg font-extrabold tracking-[0.04em] text-mint-300 sm:text-xl">{{ $part }}</p>
                                        <p class="mt-1.5 text-[9px] uppercase tracking-[0.12em] text-white/40 sm:text-[11px]">{{ $label }}</p>
                                    </div>
                                @endforeach
                            </div>
                            <div class="bg-white p-5 text-[14px] leading-relaxed text-muted">
                                <strong class="text-ink">NG-FC-AMAC-4K7Q</strong> identifies a location in the Abuja Municipal Area Council of the Federal Capital Territory. The pilot reference is permanent and works alongside street names and property numbers.
                            </div>
                        </div>

                        <div class="mt-7 grid gap-3 sm:grid-cols-2">
                            @foreach ([
                                ['map-pin', content('address.feature_one_title'), content('address.feature_one_text')],
                                ['shield', content('address.feature_two_title'), content('address.feature_two_text')],
                                ['globe', content('address.feature_three_title'), content('address.feature_three_text')],
                                ['lock', content('address.feature_four_title'), content('address.feature_four_text')],
                            ] as [$icon, $title, $text])
                                <div class="rounded-xl border border-line bg-white p-5">
                                    <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-mint-100 text-brand-800"><x-icon :name="$icon" class="h-4 w-4" /></span>
                                    <h3 class="mt-3 text-[14px] font-bold text-ink">{{ $title }}</h3>
                                    <p class="mt-1.5 text-[13px] leading-relaxed text-muted">{{ $text }}</p>
                                </div>
                            @endforeach
                        </div>

                        <div class="nac-callout mt-6">
                            <p><strong>Pilot service.</strong> {{ content('address.callout') }} <a href="{{ route('page.show', 'digital-addressing') }}#verification">Read about address verification</a>.</p>
                        </div>
                    </div>

                    <aside class="space-y-4 lg:col-span-4">
                        <div class="rounded-xl border border-line bg-mint-50 p-5">
                            <p class="text-[11px] font-bold uppercase tracking-[0.12em] text-brand-700">{{ content('address.samples_label') }}</p>
                            <div class="mt-3 space-y-2">
                                @foreach ($samples as $sample)
                                    <a href="{{ route('address.lookup', ['q' => $sample->code]) }}" class="group flex items-center justify-between gap-3 rounded-lg border border-line bg-white px-3.5 py-2.5 transition hover:border-brand-300">
                                        <span class="min-w-0">
                                            <span class="block font-mono text-[12px] font-bold text-brand-800">{{ $sample->code }}</span>
                                            <span class="mt-0.5 block truncate text-[11px] text-ink/40">{{ $sample->area }}, {{ $sample->state }}</span>
                                        </span>
                                        <x-icon name="arrow-up-right" class="h-3 w-3 shrink-0 text-ink/30 group-hover:text-brand-600" />
                                    </a>
                                @endforeach
                            </div>
                            <p class="mt-3 text-[10.5px] leading-relaxed text-ink/35">{{ content('address.samples_note') }}</p>
                        </div>

                        <div class="rounded-xl border border-line bg-white p-5">
                            <p class="text-[11px] font-bold uppercase tracking-[0.12em] text-brand-700">{{ content('address.coverage_label') }}</p>
                            <p class="mt-2.5 text-[13px] leading-relaxed text-muted">{{ content('address.coverage_text') }}</p>
                            <div class="mt-3 flex flex-wrap gap-1">
                                @foreach ($states as $state)
                                    <span class="rounded bg-mint-50 px-2 py-1 text-[10.5px] font-medium text-brand-800">{{ $state }}</span>
                                @endforeach
                            </div>
                            <a href="{{ route('page.show', 'address-standards') }}" class="link-arrow mt-3.5 text-[12px]">
                                About the standards
                                <x-icon name="arrow-right" class="h-3 w-3" />
                            </a>
                        </div>

                        <div class="rounded-xl bg-brand-950 p-5 text-white">
                            <p class="text-[11px] font-bold uppercase tracking-[0.12em] text-mint-300">{{ content('address.institutions_label') }}</p>
                            <h3 class="mt-2 font-display text-[14px] font-extrabold">{{ content('address.institutions_heading') }}</h3>
                            <p class="mt-1.5 text-[13px] leading-relaxed text-white/55">{{ content('address.institutions_body') }}</p>
                            <a href="{{ route('contact.show', ['category' => 'Data access and verification']) }}" class="mt-3 inline-flex items-center gap-1.5 text-[13px] font-semibold text-mint-300">
                                {{ content('address.institutions_cta') }}
                                <x-icon name="arrow-right" class="h-3.5 w-3.5" />
                            </a>
                        </div>
                    </aside>
                </div>
            @endif
        </div>
    </section>
@endsection
