<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — NAC CMS</title>
    <meta name="robots" content="noindex, nofollow">
    <link rel="icon" type="image/png" href="{{ content_image('global.favicon') }}">
    <link rel="apple-touch-icon" href="{{ content_image('global.favicon') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="bg-slate-100 font-sans text-slate-800 antialiased">
    @php
        $user = auth()->user();

        $navGroups = [
            'Overview' => [
                ['Dashboard', 'admin.dashboard', 'dashboard', null],
            ],
            'Content' => [
                ['Site content', 'admin.content.edit', 'edit', 'admin.content.*'],
                ['Navigation', 'admin.navigation.index', 'menu', 'admin.navigation.*'],
                ['News & articles', 'admin.posts.index', 'newspaper', 'admin.posts.*'],
                ['Categories', 'admin.categories.index', 'tag', 'admin.categories.*'],
                ['Pages', 'admin.pages.index', 'file-check', 'admin.pages.*'],
                ['Programmes', 'admin.programmes.index', 'layers', 'admin.programmes.*'],
                ['Focus areas', 'admin.focus-areas.index', 'target', 'admin.focus-areas.*'],
                ['Homepage slides', 'admin.sliders.index', 'sliders', 'admin.sliders.*'],
            ],
            'Coverage' => [
                ['States & LGAs', 'admin.states.index', 'map', 'admin.states.*'],
                ['Digital address register', 'admin.address-codes.index', 'map-pin', 'admin.address-codes.*'],
            ],
            'Media & documents' => [
                ['Publications', 'admin.publications.index', 'document', 'admin.publications.*'],
                ['Gallery', 'admin.gallery.index', 'image', 'admin.gallery.*'],
                ['Members', 'admin.team.index', 'users', 'admin.team.*'],
                ['Partners', 'admin.partners.index', 'link', 'admin.partners.*'],
                ['FAQs', 'admin.faqs.index', 'help', 'admin.faqs.*'],
            ],
            'Engagement' => [
                ['Messages', 'admin.messages.index', 'inbox', 'admin.messages.*'],
                ['Subscribers', 'admin.subscribers.index', 'mail-open', 'admin.subscribers.*'],
            ],
            'System' => array_values(array_filter([
                $user?->isAdmin() ? ['Settings', 'admin.settings.edit', 'settings', 'admin.settings.*'] : null,
                $user?->isAdmin() ? ['Users', 'admin.users.index', 'user', 'admin.users.*'] : null,
            ])),
        ];
    @endphp

    <div class="min-h-screen lg:flex">
        <aside data-admin-sidebar class="admin-sidebar fixed inset-y-0 left-0 z-50 flex w-[262px] -translate-x-full flex-col bg-brand-950 text-white transition-transform duration-300 lg:translate-x-0">
            <div class="flex h-16 shrink-0 items-center gap-3 border-b border-white/10 px-5">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-white p-0.5">
                    <img src="{{ content_image('global.logo') }}" alt="" class="h-full w-full object-contain" width="40" height="40">
                </span>
                <div class="leading-tight">
                    <p class="font-display text-[13.5px] font-bold">NAC <span class="text-mint-300">CMS</span></p>
                    <p class="mt-0.5 text-[9px] font-medium uppercase tracking-[0.14em] text-white/35">National Addressing Council</p>
                </div>
                <button type="button" data-admin-toggle class="ml-auto text-white/50 transition hover:text-white lg:hidden" aria-label="Close menu">
                    <x-icon name="close" class="h-5 w-5" />
                </button>
            </div>

            <nav class="flex-1 space-y-3.5 overflow-y-auto px-3.5 py-4" aria-label="Administration">
                @foreach ($navGroups as $group => $links)
                    <div>
                        <p class="mb-1.5 px-3 text-[10.5px] font-semibold uppercase tracking-[0.16em] text-white/25">{{ $group }}</p>
                        <div class="space-y-0.5">
                            @foreach ($links as [$label, $route, $icon, $pattern])
                                <a href="{{ route($route) }}" class="admin-nav-link {{ ($pattern ? is_active_route($pattern) : is_active_route($route)) ? 'is-active' : '' }}">
                                    <x-icon :name="$icon" class="h-[18px] w-[18px] shrink-0 text-white/40" />
                                    <span class="flex-1">{{ $label }}</span>
                                    @if ($label === 'Messages' && ($unreadMessages ?? 0) > 0)
                                        <span class="inline-flex h-5 min-w-5 items-center justify-center rounded-full bg-mint-300 px-1.5 text-[10px] font-bold text-brand-950">{{ $unreadMessages }}</span>
                                    @endif
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </nav>

            <div class="shrink-0 border-t border-white/10 p-3.5">
                <div class="flex items-center gap-3 rounded-xl bg-white/[0.06] px-3 py-2.5">
                    <a href="{{ route('admin.profile.edit') }}" class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-mint-300 font-display text-[11px] font-bold text-brand-950">{{ initials($user?->name ?? 'NAC') }}</a>
                    <a href="{{ route('admin.profile.edit') }}" class="min-w-0 flex-1">
                        <p class="truncate text-[12px] font-semibold text-white">{{ $user?->name }}</p>
                        <p class="truncate text-[10px] capitalize text-white/40">{{ $user?->role }}</p>
                    </a>
                    <form action="{{ route('admin.logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="text-white/40 transition hover:text-red-300" aria-label="Sign out" title="Sign out">
                            <x-icon name="log-out" class="h-[17px] w-[17px]" />
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <div class="flex min-w-0 flex-1 flex-col lg:pl-[262px]">
            <header class="sticky top-0 z-40 flex h-16 items-center justify-between gap-4 border-b border-slate-200 bg-white/95 px-4 backdrop-blur sm:px-6 lg:px-8">
                <div class="flex min-w-0 items-center gap-3">
                    <button type="button" data-admin-toggle class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 text-slate-600 lg:hidden" aria-label="Open menu">
                        <x-icon name="menu" class="h-5 w-5" />
                    </button>
                    <div class="min-w-0">
                        <p class="text-[10px] font-semibold uppercase tracking-[0.12em] text-slate-400">Administration</p>
                        <p class="truncate font-display text-[14px] font-semibold text-slate-800">@yield('heading', 'Dashboard')</p>
                    </div>
                </div>

                <div class="flex items-center gap-2.5">
                    <a href="{{ route('admin.messages.index') }}" class="relative inline-flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 text-slate-500 transition hover:border-brand-300 hover:text-brand-700" aria-label="Messages">
                        <x-icon name="inbox" class="h-[18px] w-[18px]" />
                        @if (($unreadMessages ?? 0) > 0)
                            <span class="absolute -right-1 -top-1 inline-flex h-4 min-w-4 items-center justify-center rounded-full bg-mint-300 px-1 text-[9px] font-bold text-brand-950">{{ $unreadMessages }}</span>
                        @endif
                    </a>
                    <a href="{{ route('home') }}" target="_blank" rel="noopener" class="hidden items-center gap-2 rounded-lg border border-slate-200 px-3.5 py-2 text-[12px] font-semibold text-slate-600 transition hover:border-brand-300 hover:text-brand-700 sm:inline-flex">
                        View site
                        <x-icon name="external" class="h-3.5 w-3.5" />
                    </a>
                    <a href="{{ route('admin.profile.edit') }}" class="flex items-center gap-2.5 rounded-lg py-1 pl-1 pr-2 transition hover:bg-slate-50">
                        <span class="flex h-8 w-8 items-center justify-center rounded-full bg-brand-800 font-display text-[10.5px] font-bold text-white">{{ initials($user?->name ?? 'NAC') }}</span>
                        <span class="hidden leading-tight sm:block">
                            <span class="block text-[12px] font-semibold text-slate-800">{{ $user?->name }}</span>
                            <span class="block text-[10px] capitalize text-slate-400">{{ $user?->role }}</span>
                        </span>
                    </a>
                </div>
            </header>

            <main class="flex-1 px-4 py-6 sm:px-6 lg:px-8 lg:py-8">
                @if (session('status'))
                    <div data-flash class="mb-5 flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3.5">
                        <span class="mt-0.5 inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-emerald-700">
                            <x-icon name="check" class="h-3.5 w-3.5" />
                        </span>
                        <p class="flex-1 pt-0.5 text-[13px] font-medium text-emerald-800">{{ session('status') }}</p>
                        <button type="button" data-dismiss class="text-emerald-500 transition hover:text-emerald-800" aria-label="Dismiss">
                            <x-icon name="close" class="h-4 w-4" />
                        </button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3.5">
                        <div class="flex items-start gap-3">
                            <x-icon name="alert" class="mt-0.5 h-4 w-4 shrink-0 text-red-600" />
                            <div class="text-[12.5px] text-red-800">
                                <p class="font-semibold">Please correct the following:</p>
                                <ul class="mt-1 list-disc space-y-0.5 pl-4">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                @endif

                @yield('content')
            </main>

            <footer class="px-4 pb-6 text-[10.5px] text-slate-400 sm:px-6 lg:px-8">
                National Addressing Council CMS &middot; Secure administration area &middot; {{ now()->format('Y') }}
            </footer>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
