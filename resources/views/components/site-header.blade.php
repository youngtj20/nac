@php
    $slug = request()->route('slug');
@endphp

@if (setting('announcement_enabled', '1') === '1' && setting('announcement_text'))
    <div data-announcement class="announcement-bar">
        <div class="header-x flex min-h-10 items-center justify-between gap-4 py-2">
            <div class="flex min-w-0 items-center gap-2.5">
                <span class="flex h-3 w-5 shrink-0 overflow-hidden rounded-[2px]" aria-hidden="true">
                    <span class="h-full w-1/3 bg-[#008751]"></span>
                    <span class="h-full w-1/3 bg-white"></span>
                    <span class="h-full w-1/3 bg-[#008751]"></span>
                </span>
                <span class="hidden shrink-0 text-[13px] font-semibold uppercase tracking-[0.07em] text-white/85 sm:inline">Federal Republic of Nigeria</span>
                <span class="hidden h-3 w-px shrink-0 bg-white/20 sm:block"></span>
                <span class="hidden truncate text-[13px] text-white/55 xl:block">Official website of the National Addressing Council</span>
            </div>
            <div class="flex min-w-0 items-center gap-2.5">
                <a href="{{ url(setting('announcement_url', '/resources/publications')) }}" class="announcement-link min-w-0">
                    <span class="hidden max-w-[420px] truncate text-[13px] lg:inline xl:max-w-[480px] 2xl:max-w-[560px]">{{ setting('announcement_text') }}</span>
                    <span class="whitespace-nowrap text-[13px] font-semibold uppercase tracking-[0.06em]">{{ setting('announcement_label', 'Read more') }}</span>
                    <x-icon name="arrow-right" class="h-3.5 w-3.5 shrink-0" />
                </a>
                <button type="button" data-announcement-close class="rounded-full p-1 text-white/50 transition hover:bg-white/10 hover:text-white" aria-label="Dismiss announcement">
                    <x-icon name="close" class="h-3.5 w-3.5" />
                </button>
            </div>
        </div>
    </div>
@endif

<header data-site-header class="site-header">
    <div class="header-x flex h-[80px] items-center justify-between gap-3">
        <a href="{{ route('home') }}" class="group flex shrink-0 items-center gap-3" aria-label="{{ content('global.brand_name') }} home">
            <img src="{{ content_image('global.logo') }}" alt="" class="h-12 w-12 transition-transform duration-300 group-hover:scale-105" width="48" height="48">
            <span class="leading-none">
                <span class="block font-display text-[15px] font-extrabold tracking-[-0.025em] text-brand-900 sm:text-[16px]">{{ content('global.brand_name') }}</span>
                <span class="mt-1 block text-[9px] font-semibold uppercase tracking-[0.17em] text-ink/40">{{ content('global.brand_parent') }}</span>
            </span>
        </a>

        <nav class="hidden items-center xl:flex" aria-label="Primary">
            <div class="nav-item relative">
                <button type="button" class="nav-link {{ (is_active_route('leadership.index') || ($slug && in_array($slug, ['about', 'governance', 'stakeholders', 'capacity-building']))) ? 'is-active' : '' }}" aria-haspopup="true">
                    About
                    <x-icon name="chevron-down" class="h-3 w-3 text-ink/35" />
                </button>
                <div class="nav-dropdown w-72">
                    <a href="{{ route('page.show', 'about') }}">Overview of the Council</a>
                    <a href="{{ route('page.show', 'about') }}#vision">Vision and mission</a>
                    <a href="{{ route('page.show', 'about') }}#history">History and background</a>
                    <a href="{{ route('leadership.index') }}">Leadership</a>
                    <a href="{{ route('page.show', 'about') }}#members">Council members</a>
                    <a href="{{ route('page.show', 'about') }}#secretariat">Secretariat</a>
                    <a href="{{ route('page.show', 'governance') }}">Governance structure</a>
                </div>
            </div>

            <div class="nav-item relative">
                <button type="button" class="nav-link {{ $slug === 'mandate' ? 'is-active' : '' }}" aria-haspopup="true">
                    Mandate
                    <x-icon name="chevron-down" class="h-3 w-3 text-ink/35" />
                </button>
                <div class="nav-dropdown w-72">
                    <a href="{{ route('page.show', 'mandate') }}">Functions of the Council</a>
                    <a href="{{ route('page.show', 'mandate') }}#policy">Policy framework</a>
                    <a href="{{ route('page.show', 'mandate') }}#legal">Legal and institutional framework</a>
                </div>
            </div>

            <div class="nav-item relative">
                <button type="button" class="nav-link {{ is_active_route('programmes.*') ? 'is-active' : '' }}" aria-haspopup="true">
                    Programmes
                    <x-icon name="chevron-down" class="h-3 w-3 text-ink/35" />
                </button>
                <div class="nav-dropdown w-[380px]">
                    <a href="{{ route('programmes.index') }}" class="flex items-center justify-between border-b border-line pb-2.5 font-semibold text-brand-800">
                        All programmes
                        <x-icon name="arrow-right" class="h-4 w-4" />
                    </a>
                    @foreach ($navProgrammes->take(6) as $programme)
                        <a href="{{ route('programmes.show', $programme) }}" class="mt-0.5">{{ $programme->title }}</a>
                    @endforeach
                </div>
            </div>

            <div class="nav-item relative">
                <button type="button" class="nav-link {{ ($slug && in_array($slug, ['national-addressing-system', 'digital-addressing', 'address-standards'])) ? 'is-active' : '' }}" aria-haspopup="true" title="National Addressing System">
                    Addressing
                    <x-icon name="chevron-down" class="h-3 w-3 text-ink/35" />
                </button>
                <div class="nav-dropdown w-[330px]">
                    <a href="{{ route('page.show', 'national-addressing-system') }}">Understanding the system</a>
                    <a href="{{ route('page.show', 'address-standards') }}">Addressing standards</a>
                    <a href="{{ route('page.show', 'address-standards') }}#street-naming">Street naming</a>
                    <a href="{{ route('page.show', 'address-standards') }}#property-numbering">Property numbering</a>
                    <a href="{{ route('page.show', 'address-standards') }}#postcodes">Postcodes</a>
                    <a href="{{ route('page.show', 'digital-addressing') }}">GIS and digital addressing</a>
                    <a href="{{ route('page.show', 'digital-addressing') }}#database">National Addressing Database</a>
                </div>
            </div>

            <div class="nav-item relative">
                <button type="button" class="nav-link {{ is_active_route('states.*') ? 'is-active' : '' }}" aria-haspopup="true">
                    States &amp; LGAs
                    <x-icon name="chevron-down" class="h-3 w-3 text-ink/35" />
                </button>
                <div class="nav-dropdown w-[300px]">
                    <a href="{{ route('states.index') }}">National coverage</a>
                    <a href="{{ route('states.index') }}#committees">State addressing committees</a>
                    <a href="{{ route('states.index') }}#lga">Local government implementation</a>
                    <a href="{{ route('states.index') }}#progress">Implementation progress</a>
                </div>
            </div>

            <div class="nav-item relative">
                <button type="button" class="nav-link {{ is_active_route('publications.*', 'faqs.*') ? 'is-active' : '' }}" aria-haspopup="true">
                    Resources
                    <x-icon name="chevron-down" class="h-3 w-3 text-ink/35" />
                </button>
                <div class="nav-dropdown w-[300px]">
                    <a href="{{ route('publications.index') }}">Publications library</a>
                    <a href="{{ route('page.show', 'address-standards') }}">Standards and guidelines</a>
                    <a href="{{ route('publications.index', ['category' => 'Reports']) }}">Reports</a>
                    <a href="{{ route('faqs.index') }}">Frequently asked questions</a>
                    <a href="{{ route('address.lookup') }}">Address verification</a>
                    <a href="{{ route('page.show', 'capacity-building') }}">Learning materials</a>
                </div>
            </div>

            <div class="nav-item relative">
                <button type="button" class="nav-link {{ is_active_route('news.*', 'gallery.*') ? 'is-active' : '' }}" aria-haspopup="true">
                    News
                    <x-icon name="chevron-down" class="h-3 w-3 text-ink/35" />
                </button>
                <div class="nav-dropdown w-[310px]">
                    <a href="{{ route('news.index') }}">Latest news</a>
                    <a href="{{ route('news.index', ['category' => 'state-implementation']) }}">State implementation updates</a>
                    <a href="{{ route('news.index', ['category' => 'press-releases']) }}">Press releases</a>
                    <a href="{{ route('news.index', ['category' => 'events']) }}">Events and conferences</a>
                    <a href="{{ route('news.index', ['category' => 'speeches']) }}">Speeches and statements</a>
                    <a href="{{ route('gallery.index') }}">Photo gallery</a>
                </div>
            </div>

            <a href="{{ route('contact.show') }}" class="nav-link {{ is_active_route('contact.*') ? 'is-active' : '' }}">Contact</a>
        </nav>

        <div class="flex items-center gap-2">
            <button type="button" data-search-open class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-line text-ink/60 transition hover:border-brand-300 hover:text-brand-800" aria-label="Search this website">
                <x-icon name="search" class="h-[17px] w-[17px]" />
            </button>
            <a href="{{ route('address.lookup') }}" class="hidden items-center gap-2 whitespace-nowrap rounded-full bg-brand-800 px-3 py-2.5 text-[0.8125rem] font-semibold text-white transition-colors hover:bg-brand-900 sm:inline-flex">
                <x-icon name="map-pin" class="h-4 w-4 text-mint-300" />
                <span class="hidden 2xl:inline">{{ content('global.header_verify_full') }}</span>
                <span class="2xl:hidden">{{ content('global.header_verify_short') }}</span>
            </a>
            <button type="button" data-mobile-open class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-line text-brand-900 xl:hidden" aria-label="Open menu" aria-expanded="false">
                <x-icon name="menu" class="h-5 w-5" />
            </button>
        </div>
    </div>
</header>

{{-- Mobile navigation --}}
<div data-mobile-nav class="fixed inset-0 z-[90] hidden bg-white xl:hidden">
    <div class="flex h-[80px] items-center justify-between border-b border-line px-5">
        <a href="{{ route('home') }}" class="flex items-center gap-3">
            <img src="{{ content_image('global.logo') }}" alt="" class="h-10 w-10" width="40" height="40">
            <span class="font-display text-[14px] font-extrabold text-brand-900">{{ content('global.brand_name') }}</span>
        </a>
        <button type="button" data-mobile-close class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-line text-ink/70" aria-label="Close menu">
            <x-icon name="close" class="h-5 w-5" />
        </button>
    </div>
    <div class="h-[calc(100vh-80px)] overflow-y-auto px-5 py-5">
        <a href="{{ route('home') }}" class="block border-b border-line py-3.5 text-[16px] font-bold text-ink">Home</a>
        <details class="group border-b border-line py-1.5">
            <summary class="flex cursor-pointer list-none items-center justify-between py-2.5 text-[16px] font-bold text-ink">
                About the Council
                <x-icon name="chevron-down" class="h-4 w-4 text-ink/40 transition group-open:rotate-180" />
            </summary>
            <div class="space-y-0.5 pb-3 pl-1">
                <a href="{{ route('page.show', 'about') }}" class="block py-2 text-[15px] text-ink/65">Overview</a>
                <a href="{{ route('page.show', 'about') }}#vision" class="block py-2 text-[15px] text-ink/65">Vision and mission</a>
                <a href="{{ route('page.show', 'about') }}#history" class="block py-2 text-[15px] text-ink/65">History</a>
                <a href="{{ route('leadership.index') }}" class="block py-2 text-[15px] text-ink/65">Leadership</a>
                <a href="{{ route('page.show', 'about') }}#members" class="block py-2 text-[15px] text-ink/65">Council members</a>
                <a href="{{ route('page.show', 'about') }}#secretariat" class="block py-2 text-[15px] text-ink/65">Secretariat</a>
                <a href="{{ route('page.show', 'governance') }}" class="block py-2 text-[15px] text-ink/65">Governance</a>
            </div>
        </details>
        <details class="group border-b border-line py-1.5">
            <summary class="flex cursor-pointer list-none items-center justify-between py-2.5 text-[16px] font-bold text-ink">
                Our Mandate
                <x-icon name="chevron-down" class="h-4 w-4 text-ink/40 transition group-open:rotate-180" />
            </summary>
            <div class="space-y-0.5 pb-3 pl-1">
                <a href="{{ route('page.show', 'mandate') }}" class="block py-2 text-[15px] text-ink/65">Functions</a>
                <a href="{{ route('page.show', 'mandate') }}#policy" class="block py-2 text-[15px] text-ink/65">Policy framework</a>
                <a href="{{ route('page.show', 'mandate') }}#legal" class="block py-2 text-[15px] text-ink/65">Legal and institutional framework</a>
            </div>
        </details>
        <details class="group border-b border-line py-1.5">
            <summary class="flex cursor-pointer list-none items-center justify-between py-2.5 text-[16px] font-bold text-ink">
                Programmes
                <x-icon name="chevron-down" class="h-4 w-4 text-ink/40 transition group-open:rotate-180" />
            </summary>
            <div class="space-y-0.5 pb-3 pl-1">
                <a href="{{ route('programmes.index') }}" class="block py-2 text-[15px] font-semibold text-brand-800">All programmes</a>
                @foreach ($navProgrammes as $programme)
                    <a href="{{ route('programmes.show', $programme) }}" class="block py-2 text-[15px] text-ink/65">{{ $programme->title }}</a>
                @endforeach
            </div>
        </details>
        <details class="group border-b border-line py-1.5">
            <summary class="flex cursor-pointer list-none items-center justify-between py-2.5 text-[16px] font-bold text-ink">
                National Addressing System
                <x-icon name="chevron-down" class="h-4 w-4 text-ink/40 transition group-open:rotate-180" />
            </summary>
            <div class="space-y-0.5 pb-3 pl-1">
                <a href="{{ route('page.show', 'national-addressing-system') }}" class="block py-2 text-[15px] text-ink/65">Understanding the system</a>
                <a href="{{ route('page.show', 'address-standards') }}" class="block py-2 text-[15px] text-ink/65">Addressing standards</a>
                <a href="{{ route('page.show', 'address-standards') }}#street-naming" class="block py-2 text-[15px] text-ink/65">Street naming</a>
                <a href="{{ route('page.show', 'address-standards') }}#property-numbering" class="block py-2 text-[15px] text-ink/65">Property numbering</a>
                <a href="{{ route('page.show', 'address-standards') }}#postcodes" class="block py-2 text-[15px] text-ink/65">Postcodes</a>
                <a href="{{ route('page.show', 'digital-addressing') }}" class="block py-2 text-[15px] text-ink/65">GIS and digital addressing</a>
                <a href="{{ route('page.show', 'digital-addressing') }}#database" class="block py-2 text-[15px] text-ink/65">National Addressing Database</a>
            </div>
        </details>
        <details class="group border-b border-line py-1.5">
            <summary class="flex cursor-pointer list-none items-center justify-between py-2.5 text-[16px] font-bold text-ink">
                States &amp; LGAs
                <x-icon name="chevron-down" class="h-4 w-4 text-ink/40 transition group-open:rotate-180" />
            </summary>
            <div class="space-y-0.5 pb-3 pl-1">
                <a href="{{ route('states.index') }}" class="block py-2 text-[15px] text-ink/65">National coverage</a>
                <a href="{{ route('states.index') }}#committees" class="block py-2 text-[15px] text-ink/65">State committees</a>
                <a href="{{ route('states.index') }}#lga" class="block py-2 text-[15px] text-ink/65">LGA implementation</a>
            </div>
        </details>
        <details class="group border-b border-line py-1.5">
            <summary class="flex cursor-pointer list-none items-center justify-between py-2.5 text-[16px] font-bold text-ink">
                Resources
                <x-icon name="chevron-down" class="h-4 w-4 text-ink/40 transition group-open:rotate-180" />
            </summary>
            <div class="space-y-0.5 pb-3 pl-1">
                <a href="{{ route('publications.index') }}" class="block py-2 text-[15px] text-ink/65">Publications library</a>
                <a href="{{ route('faqs.index') }}" class="block py-2 text-[15px] text-ink/65">FAQs</a>
                <a href="{{ route('page.show', 'capacity-building') }}" class="block py-2 text-[15px] text-ink/65">Learning materials</a>
                <a href="{{ route('address.lookup') }}" class="block py-2 text-[15px] text-ink/65">Address verification</a>
            </div>
        </details>
        <details class="group border-b border-line py-1.5">
            <summary class="flex cursor-pointer list-none items-center justify-between py-2.5 text-[16px] font-bold text-ink">
                News &amp; Media
                <x-icon name="chevron-down" class="h-4 w-4 text-ink/40 transition group-open:rotate-180" />
            </summary>
            <div class="space-y-0.5 pb-3 pl-1">
                <a href="{{ route('news.index') }}" class="block py-2 text-[15px] text-ink/65">Latest news</a>
                <a href="{{ route('news.index', ['category' => 'state-implementation']) }}" class="block py-2 text-[15px] text-ink/65">State implementation updates</a>
                <a href="{{ route('news.index', ['category' => 'press-releases']) }}" class="block py-2 text-[15px] text-ink/65">Press releases</a>
                <a href="{{ route('news.index', ['category' => 'events']) }}" class="block py-2 text-[15px] text-ink/65">Events</a>
                <a href="{{ route('news.index', ['category' => 'speeches']) }}" class="block py-2 text-[15px] text-ink/65">Speeches and statements</a>
                <a href="{{ route('gallery.index') }}" class="block py-2 text-[15px] text-ink/65">Photo gallery</a>
            </div>
        </details>
        <a href="{{ route('contact.show') }}" class="block border-b border-line py-3.5 text-[16px] font-bold text-ink">Contact</a>

        <div class="mt-6 grid gap-2.5">
            <a href="{{ route('address.lookup') }}" class="btn-primary w-full">
                <x-icon name="map-pin" class="h-4 w-4 text-mint-300" />
                Address verification
            </a>
            <a href="{{ route('publications.index') }}" class="btn-outline w-full">
                <x-icon name="download" class="h-4 w-4" />
                Publications library
            </a>
        </div>

        <div class="mt-6 space-y-3 rounded-xl bg-mint-50 p-5 text-[14px] text-ink/65">
            <p class="flex items-start gap-3"><x-icon name="map-pin" class="mt-0.5 h-4 w-4 shrink-0 text-brand-700" /> {{ setting('address') }}</p>
            <p class="flex items-center gap-3"><x-icon name="phone" class="h-4 w-4 shrink-0 text-brand-700" /> {{ setting('phone') }}</p>
            <p class="flex items-center gap-3"><x-icon name="mail" class="h-4 w-4 shrink-0 text-brand-700" /> {{ setting('email') }}</p>
        </div>
    </div>
</div>

{{-- Search overlay --}}
<div data-search-panel class="search-overlay hidden">
    <div class="container-x flex h-full flex-col pt-24">
        <div class="flex items-center justify-between">
            <p class="eyebrow !text-mint-300">Search the Council</p>
            <button type="button" data-search-close class="inline-flex h-11 w-11 items-center justify-center rounded-full border border-white/20 text-white/80 transition hover:bg-white/10" aria-label="Close search">
                <x-icon name="close" class="h-5 w-5" />
            </button>
        </div>
        <form action="{{ route('search.index') }}" method="GET" class="mt-8">
            <div class="flex items-center gap-4 border-b border-white/20 pb-5">
                <x-icon name="search" class="h-7 w-7 text-mint-300" />
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Search news, programmes, standards and publications..." class="w-full bg-transparent font-display text-2xl font-bold text-white placeholder:text-white/30 focus:outline-none sm:text-4xl" autocomplete="off">
                <button type="submit" class="hidden shrink-0 rounded-full bg-mint-300 px-5 py-2.5 text-sm font-semibold text-brand-950 sm:inline-flex">Search</button>
            </div>
        </form>
        <div class="mt-8">
            <p class="text-[10.5px] font-semibold uppercase tracking-[0.16em] text-white/40">Popular searches</p>
            <div class="mt-4 flex flex-wrap gap-2.5">
                @foreach (['National Addressing System', 'Street naming', 'Property numbering', 'Publications', 'State implementation', 'FAQs'] as $term)
                    <a href="{{ route('search.index', ['q' => $term]) }}" class="rounded-full border border-white/15 px-4 py-2 text-[12.5px] text-white/70 transition hover:border-mint-300/60 hover:text-white">{{ $term }}</a>
                @endforeach
            </div>
        </div>
    </div>
</div>
