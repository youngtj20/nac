@extends('layouts.app')

@section('title', $state->name)
@section('meta_description', 'Addressing implementation profile for '.$state->name.', including committee status, local government coverage and priorities.')

@section('content')
    <x-ui.page-hero
        :eyebrow="content('page.state_profile.eyebrow')"
        :title="$state->name"
        :subtitle="$state->summary"
        :image="content_image('page.state_profile.image')"
        :breadcrumbs="['States & LGAs' => route('states.index'), $state->name => null]"
        :meta="[
            ['icon' => 'building', 'text' => $state->capital.' · '.$state->zone],
            ['icon' => 'map-pin', 'text' => $state->lgas_total.' local government areas'],
            ['icon' => 'check-circle', 'text' => $state->committee_status],
        ]"
    />

    <section class="section">
        <div class="container-x grid gap-10 lg:grid-cols-12 lg:gap-14">
            <div class="lg:col-span-8">
                <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ([
                        [content('state_profile.stat_capital_label'), $state->capital],
                        [content('state_profile.stat_zone_label'), $state->zone],
                        [content('state_profile.stat_lgas_label'), $state->lgas_total],
                        [content('state_profile.stat_committee_label'), $state->committee_status],
                    ] as [$label, $value])
                        <div class="rounded-xl border border-line bg-white p-4">
                            <p class="text-[10.5px] font-bold uppercase tracking-[0.1em] text-ink/40">{{ $label }}</p>
                            <p class="mt-1.5 text-[14px] font-semibold text-ink">{{ $value }}</p>
                        </div>
                    @endforeach
                </div>

                <div class="mt-6 rounded-xl border border-line bg-white p-6">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <p class="text-[10.5px] font-bold uppercase tracking-[0.1em] text-ink/40">{{ content('state_profile.implementation_label') }}</p>
                            <div class="mt-2"><x-state-status :state="$state" /></div>
                        </div>
                        <div class="text-right">
                            <p class="text-[10.5px] font-bold uppercase tracking-[0.1em] text-ink/40">{{ content('state_profile.participation_label') }}</p>
                            <p class="mt-1.5 text-[14px] font-semibold text-ink">
                                {{ $state->lgas_participating !== null ? $state->lgas_participating : 'To be confirmed' }}
                                <span class="font-normal text-ink/40">of {{ $state->lgas_total }}</span>
                            </p>
                        </div>
                    </div>
                    @if ($state->coverage_percent !== null)
                        <div class="mt-4">
                            <div class="h-2 overflow-hidden rounded-full bg-mint-100">
                                <div class="h-full rounded-full bg-brand-700" style="width: {{ $state->coverage_percent }}%"></div>
                            </div>
                            <div class="mt-1.5 flex justify-between text-[10.5px] text-ink/40">
                                <span>Indicative coverage: {{ $state->coverage_percent }}%</span>
                                <span>{{ content('state_profile.coverage_note') }}</span>
                            </div>
                        </div>
                    @endif
                </div>

                <div class="prose-nac mt-9">
                    <h2>{{ content('state_profile.committee_heading') }}</h2>
                    <p>{{ str_replace(':state', $state->name, content('state_profile.committee_body')) }}</p>
                    <p>Committee status: <strong>{{ $state->committee_status }}</strong>. {{ $state->focal_officer ? 'State focal officer: '.$state->focal_officer.'.' : 'Focal officer details are published once confirmed by the Secretariat.' }}</p>

                    <h2>{{ content('state_profile.priorities_heading') }}</h2>
                    <ul>
                        @foreach (content_lines('state_profile.priorities') as $priority)
                            <li>{{ $priority }}</li>
                        @endforeach
                    </ul>

                    <h2>{{ content('state_profile.related_heading') }}</h2>
                    <p>{{ content('state_profile.related_body') }}</p>
                </div>

                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('programmes.index') }}" class="btn-primary">{{ content('state_profile.explore_label') }}</a>
                    <a href="{{ route('contact.show', ['category' => 'State and Local Government implementation']) }}" class="btn-outline">{{ content('state_profile.contact_label') }}</a>
                </div>

                <p class="mt-5 text-[11.5px] leading-relaxed text-ink/40">{{ content('state_profile.note') }}</p>
            </div>

            <aside class="space-y-5 lg:col-span-4">
                <div class="rounded-2xl border border-line bg-white p-5">
                    <div class="flex items-center justify-between">
                        <p class="text-[11px] font-bold uppercase tracking-[0.12em] text-ink/45">{{ content('state_profile.map_label') }}</p>
                        <a href="{{ route('states.index') }}" class="text-[11.5px] font-semibold text-brand-700">{{ content('state_profile.all_states_label') }}</a>
                    </div>
                    <div class="mt-3">
                        @include('partials.nigeria-map', ['states' => $states])
                    </div>
                    <style>
                        #map-{{ $state->slug }} { --state-fill: #004E34; stroke: #003726; stroke-width: 2.4; }
                    </style>
                    <p class="mt-2 text-center text-[10.5px] text-ink/35">{{ content('state_profile.map_attribution') }}</p>
                </div>

                <div class="rounded-2xl border border-line bg-mint-50 p-5">
                    <p class="text-[11px] font-bold uppercase tracking-[0.12em] text-brand-700">{{ str_replace(':zone', $state->zone, content('state_profile.other_states_label')) }}</p>
                    <div class="mt-3 space-y-1">
                        @foreach ($others as $other)
                            <a href="{{ route('states.show', $other) }}" class="flex items-center justify-between rounded-lg px-2 py-2 text-[13.5px] text-ink/65 transition hover:bg-white hover:text-brand-800">
                                {{ $other->name }}
                                <x-icon name="chevron-right" class="h-3 w-3 opacity-40" />
                            </a>
                        @endforeach
                    </div>
                </div>

                <div class="rounded-2xl bg-brand-950 p-5 text-white">
                    <p class="text-[11px] font-bold uppercase tracking-[0.12em] text-mint-300">{{ content('state_profile.resources_label') }}</p>
                    <h3 class="mt-2 font-display text-[15px] font-extrabold">{{ content('state_profile.resources_heading') }}</h3>
                    <p class="mt-1.5 text-[12.5px] leading-relaxed text-white/55">{{ content('state_profile.resources_body') }}</p>
                    <a href="{{ route('publications.index') }}" class="mt-3 inline-flex items-center gap-1.5 text-[12.5px] font-semibold text-mint-300">
                        {{ content('state_profile.resources_cta') }}
                        <x-icon name="arrow-right" class="h-3.5 w-3.5" />
                    </a>
                </div>
            </aside>
        </div>
    </section>
@endsection
