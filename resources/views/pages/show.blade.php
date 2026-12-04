@extends('layouts.app')

@section('title', $page->meta_title ?: $page->title)
@section('meta_description', $page->meta_description ?: excerpt_text($page->excerpt ?: $page->body, 155))

@section('content')
    <x-ui.page-hero
        :eyebrow="content('global.page_eyebrow')"
        :title="$page->title"
        :subtitle="$page->subtitle"
        :image="media_url($page->featured_image)"
        :breadcrumbs="[$page->title => null]"
    />

    <section class="section">
        <div class="container-x grid gap-10 lg:grid-cols-12 lg:gap-14">
            <article class="lg:col-span-8">
                <div class="prose-nac">
                    {!! safe_html($page->body) !!}
                </div>

                <div class="mt-10 flex flex-col gap-4 rounded-xl border border-line bg-mint-50 px-5 py-5 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="text-[13px] font-bold text-ink">{{ content('page.alternative_heading') }}</p>
                        <p class="mt-1 text-[11.5px] text-muted">{{ content('page.alternative_body') }}</p>
                    </div>
                    <a href="{{ route('contact.show') }}" class="btn-outline btn-sm shrink-0">{{ content('page.alternative_cta') }}</a>
                </div>
            </article>

            <aside class="space-y-5 lg:col-span-4">
                @if (! empty($sections))
                    <div class="rounded-xl border border-line bg-white p-5">
                        <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-brand-700">{{ content('page.sidebar_on_this_page') }}</p>
                        <ul class="mt-3 space-y-0.5">
                            @foreach ($sections as $section)
                                <li>
                                    <a href="#{{ $section['id'] }}" class="flex items-center justify-between gap-3 rounded-md px-2 py-2 text-[12px] text-ink/60 transition hover:bg-mint-50 hover:text-brand-800">
                                        {{ $section['title'] }}
                                        <x-icon name="chevron-right" class="h-3 w-3 shrink-0 opacity-30" />
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="rounded-xl border border-line bg-white p-5">
                    <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-brand-700">{{ content('page.sidebar_council_info') }}</p>
                    <ul class="mt-3 space-y-0.5">
                        @foreach ([
                            ['About the Council', route('page.show', 'about')],
                            ['Our mandate', route('page.show', 'mandate')],
                            ['National Addressing System', route('page.show', 'national-addressing-system')],
                            ['Leadership', route('leadership.index')],
                            ['Governance', route('page.show', 'governance')],
                            ['Stakeholders', route('page.show', 'stakeholders')],
                        ] as [$label, $url])
                            <li>
                                <a href="{{ $url }}" class="flex items-center justify-between gap-3 rounded-md px-2 py-2 text-[12px] text-ink/60 transition hover:bg-mint-50 hover:text-brand-800">
                                    {{ $label }}
                                    <x-icon name="chevron-right" class="h-3 w-3 shrink-0 opacity-30" />
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="rounded-xl bg-brand-950 p-5 text-white">
                    <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-white/10 text-mint-300"><x-icon name="book" class="h-4 w-4" /></span>
                    <h3 class="mt-3 font-display text-[14px] font-extrabold">{{ content('page.sidebar_standards_heading') }}</h3>
                    <p class="mt-1.5 text-[11.5px] leading-relaxed text-white/55">{{ content('page.sidebar_standards_body') }}</p>
                    <a href="{{ route('publications.index') }}" class="mt-3 inline-flex items-center gap-1.5 text-[11.5px] font-semibold text-mint-300">
                        {{ content('page.sidebar_standards_link') }}
                        <x-icon name="arrow-right" class="h-3.5 w-3.5" />
                    </a>
                </div>

                <div class="rounded-xl border border-line bg-white p-5">
                    <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-brand-700">{{ content('page.sidebar_contact_heading') }}</p>
                    <ul class="mt-3 space-y-2.5 text-[11.5px] text-ink/60">
                        <li class="flex gap-2.5"><x-icon name="map-pin" class="mt-0.5 h-3.5 w-3.5 shrink-0 text-brand-600" /> {{ setting('address') }}</li>
                        <li class="flex gap-2.5"><x-icon name="phone" class="mt-0.5 h-3.5 w-3.5 shrink-0 text-brand-600" /> {{ setting('phone') }}</li>
                        <li class="flex gap-2.5"><x-icon name="mail" class="mt-0.5 h-3.5 w-3.5 shrink-0 text-brand-600" /> {{ setting('email') }}</li>
                    </ul>
                    <a href="{{ route('contact.show') }}" class="mt-3 inline-flex items-center gap-1.5 text-[11.5px] font-semibold text-brand-700">
                        {{ content('page.sidebar_contact_cta') }}
                        <x-icon name="arrow-right" class="h-3.5 w-3.5" />
                    </a>
                </div>
            </aside>
        </div>
    </section>
@endsection
