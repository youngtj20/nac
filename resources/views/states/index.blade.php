@extends('layouts.app')

@section('title', 'States and LGAs')
@section('meta_description', 'National coverage of the National Addressing System across the 36 states and the Federal Capital Territory.')

@section('content')
    <x-ui.page-hero
        :eyebrow="content('page.states.eyebrow')"
        :title="content('page.states.title')"
        :subtitle="content('page.states.subtitle')"
        :image="content_image('page.states.image')"
        :breadcrumbs="['States & LGAs' => null]"
    />

    <section class="border-b border-line bg-white">
        <div class="container-x">
            <div class="grid grid-cols-2 divide-line lg:grid-cols-4 lg:divide-x">
                @foreach ([
                    [$summary['states'], 'States and the FCT'],
                    [number_format($summary['lgas']), 'Local government areas'],
                    [$summary['committees'], 'Committees constituted'],
                    [$summary['active'], 'In implementation'],
                ] as $index => [$value, $label])
                    <div class="py-6 {{ $index < 2 ? 'border-b border-line lg:border-b-0' : '' }} {{ $index % 2 === 0 ? 'pr-5' : 'pl-5 lg:pl-6' }} {{ $index > 0 ? 'lg:pl-6' : '' }}">
                        <p class="font-display text-[1.7rem] font-extrabold leading-none tracking-[-0.04em] text-brand-900">{{ $value }}</p>
                        <p class="mt-2 text-[11px] font-semibold uppercase tracking-[0.1em] text-muted">{{ $label }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container-x grid items-start gap-10 lg:grid-cols-12 lg:gap-14">
            <div class="lg:col-span-7">
                <div class="rounded-2xl border border-line bg-white p-4 shadow-soft sm:p-6">
                    @include('partials.nigeria-map', ['states' => $allStates])
                    <div class="mt-4 flex flex-col gap-3 border-t border-line pt-4 sm:flex-row sm:items-center sm:justify-between">
                        <div class="flex flex-wrap items-center gap-x-4 gap-y-2 text-[11px] text-ink/55">
                            @foreach (['Advanced' => '#004E34', 'Implementation' => '#007D53', 'Assessment' => '#8FD4B7', 'Engagement' => '#CCE9DD'] as $status => $color)
                                <span class="inline-flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-full" style="background: {{ $color }}"></span>{{ $status }}</span>
                            @endforeach
                        </div>
                        <span class="text-[10.5px] text-ink/35">Boundaries: geoBoundaries / GRID3 (CC BY 4.0)</span>
                    </div>
                </div>
                <p class="mt-3 text-[11.5px] leading-relaxed text-ink/40">Indicative implementation tracker for demonstration. Verified figures are maintained by the Secretariat and published as they are confirmed. Select a state to view its profile.</p>
            </div>

            <div class="lg:col-span-5">
                <span class="eyebrow-pill">How coverage is organised</span>
                <h2 class="display-2 mt-4 text-ink">National coordination, state delivery.</h2>
                <p class="mt-4 text-[1.0625rem] leading-relaxed text-muted">Local government authorities generate street and property records. State Addressing Committees validate and consolidate those records. The national Secretariat supports standards, quality assurance and consolidation into the National Addressing Database.</p>

                <div id="committees" class="mt-7 space-y-3 scroll-mt-28">
                    <div class="rounded-xl border border-line bg-white p-5">
                        <div class="flex items-start gap-3">
                            <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-mint-100 text-brand-800"><x-icon name="users" class="h-4 w-4" /></span>
                            <div>
                                <h3 class="text-[15px] font-bold text-ink">State Addressing Committees</h3>
                                <p class="mt-1 text-[14.5px] leading-relaxed text-muted">Coordinate implementation within each state, oversee local government teams and report progress to the Secretariat.</p>
                            </div>
                        </div>
                    </div>
                    <div class="rounded-xl border border-line bg-white p-5">
                        <div class="flex items-start gap-3">
                            <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-mint-100 text-brand-800"><x-icon name="building" class="h-4 w-4" /></span>
                            <div>
                                <h3 class="text-[15px] font-bold text-ink">Local Government Addressing Implementation Committees</h3>
                                <p class="mt-1 text-[14.5px] leading-relaxed text-muted">Lead street naming, property numbering, community consultation and local data generation.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="lga" class="section border-t border-line bg-mint-50">
        <div class="container-x">
            <div class="flex flex-col gap-5 md:flex-row md:items-end md:justify-between">
                <div class="max-w-2xl">
                    <span class="eyebrow-pill">State profiles</span>
                    <h2 class="display-2 mt-4 text-ink">Explore implementation by state</h2>
                    <p class="mt-3 text-[1.0625rem] leading-relaxed text-muted">Select a state to view its committee status, local government coverage and implementation profile.</p>
                </div>
                <form action="{{ route('states.index') }}" method="GET" class="grid w-full gap-2.5 sm:grid-cols-2 md:max-w-md">
                    <div class="sm:col-span-2">
                        <label for="state-search" class="sr-only">Search states</label>
                        <div class="flex items-center gap-2 rounded-lg border border-line bg-white px-3.5 py-2.5 focus-within:border-brand-600">
                            <x-icon name="search" class="h-4 w-4 text-ink/35" />
                            <input id="state-search" type="search" name="q" value="{{ request('q') }}" placeholder="Search state or capital" class="w-full bg-transparent text-[14px] focus:outline-none">
                        </div>
                    </div>
                    <select name="zone" class="form-select !py-2.5 !text-[14.5px]">
                        <option value="">All zones</option>
                        @foreach ($zones as $zone)
                            <option value="{{ $zone }}" @selected(request('zone') === $zone)>{{ $zone }}</option>
                        @endforeach
                    </select>
                    <select name="status" class="form-select !py-2.5 !text-[14.5px]">
                        <option value="">All statuses</option>
                        @foreach ($statuses as $status)
                            <option value="{{ $status }}" @selected(request('status') === $status)>{{ $status }}</option>
                        @endforeach
                    </select>
                    <div class="flex items-center gap-2 sm:col-span-2">
                        <button type="submit" class="btn-primary btn-sm">Filter states</button>
                        @if (request()->filled('q') || request()->filled('zone') || request()->filled('status'))
                            <a href="{{ route('states.index') }}" class="text-[12.5px] font-semibold text-ink/50 hover:text-brand-800">Clear</a>
                        @endif
                        <span class="ml-auto text-[11.5px] text-ink/40">{{ $states->count() }} shown</span>
                    </div>
                </form>
            </div>

            @if ($states->isEmpty())
                <div class="mt-10 rounded-xl border border-dashed border-line bg-white py-16 text-center">
                    <x-icon name="map-pin" class="mx-auto h-8 w-8 text-ink/20" />
                    <p class="mt-3 font-display text-[16.5px] font-bold text-ink">No states match your filters</p>
                    <a href="{{ route('states.index') }}" class="mt-3 inline-flex text-[14.5px] font-semibold text-brand-700">Show all states</a>
                </div>
            @else
                <div class="mt-9 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($states as $state)
                        <a href="{{ route('states.show', $state) }}" class="group flex flex-col rounded-xl border border-line bg-white p-5 transition-all hover:-translate-y-0.5 hover:border-brand-200 hover:shadow-soft">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <p class="font-display text-[16.5px] font-extrabold text-ink">{{ $state->name }}</p>
                                    <p class="mt-0.5 text-[11.5px] text-muted">{{ $state->capital }} · {{ $state->zone }}</p>
                                </div>
                                <x-state-status :state="$state" />
                            </div>
                            <div class="mt-4 flex items-center justify-between border-t border-line pt-3 text-[11.5px] text-ink/50">
                                <span>{{ $state->lgas_total }} LGAs</span>
                                <span class="inline-flex items-center gap-1.5 font-semibold text-brand-800">
                                    View profile
                                    <x-icon name="arrow-right" class="h-3 w-3 transition-transform group-hover:translate-x-0.5" />
                                </span>
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <section id="progress" class="section scroll-mt-24">
        <div class="container-x grid gap-10 lg:grid-cols-12 lg:gap-16">
            <div class="lg:col-span-5">
                <span class="eyebrow-pill">Implementation progress</span>
                <h2 class="display-2 mt-4 text-ink">A transparent view of delivery.</h2>
                <p class="mt-4 text-[1.0625rem] leading-relaxed text-muted">The Council proposes to publish implementation indicators so that citizens, state assemblies and partners can track progress. Indicators will only be displayed once verified by the Secretariat.</p>
                <a href="{{ route('publications.index') }}" class="btn-primary mt-6">Read implementation guidance <x-icon name="arrow-right" class="h-4 w-4" /></a>
            </div>
            <div class="lg:col-span-7">
                <div class="rounded-xl border border-line bg-white p-6">
                    <p class="text-[11px] font-bold uppercase tracking-[0.12em] text-ink/40">Proposed reporting indicators</p>
                    <div class="mt-4 divide-y divide-line">
                        @foreach ([
                            ['States engaged', 'Number of states participating in the programme'],
                            ['LGAs covered', 'Number of local government areas involved'],
                            ['Street naming', 'Implementation progress across participating LGAs'],
                            ['Property numbering', 'Implementation progress across participating LGAs'],
                            ['GIS databases', 'Availability and coverage of state datasets'],
                            ['Capacity building', 'Personnel trained and teams supported'],
                        ] as [$title, $description])
                            <div class="flex items-center justify-between gap-4 py-3">
                                <div>
                                    <p class="text-[14px] font-semibold text-ink">{{ $title }}</p>
                                    <p class="mt-0.5 text-[12px] text-muted">{{ $description }}</p>
                                </div>
                                <span class="shrink-0 rounded-full bg-mint-50 px-2.5 py-1 text-[10.5px] font-semibold uppercase tracking-[0.08em] text-brand-800">To be verified</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
