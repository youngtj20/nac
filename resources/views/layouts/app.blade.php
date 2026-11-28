<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-pt-24">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@hasSection('title')@yield('title') — @endif{{ setting('site_name', 'National Addressing Council') }}</title>
    <meta name="description" content="@yield('meta_description', setting('meta_description', 'The National Addressing Council provides strategic direction and policy guidance for Nigeria\'s National Addressing System.'))">
    <meta name="theme-color" content="#006B3F">

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ setting('site_name', 'National Addressing Council') }}">
    <meta property="og:title" content="@yield('title', setting('site_name', 'National Addressing Council'))">
    <meta property="og:description" content="@yield('meta_description', setting('meta_description', 'A standardised national addressing system for Nigeria.'))">
    @hasSection('og_image')
        <meta property="og:image" content="@yield('og_image')">
    @else
        <meta property="og:image" content="{{ content_image('global.share_image') }}">
    @endif

    <link rel="icon" type="image/png" href="{{ content_image('global.favicon') }}">
    <link rel="apple-touch-icon" href="{{ content_image('global.favicon') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <noscript><style>.reveal { opacity: 1 !important; transform: none !important; }</style></noscript>
    @stack('head')
</head>
<body class="bg-white font-sans text-ink antialiased">
    <a href="#main-content" class="sr-only z-[200] rounded-lg bg-brand-800 px-5 py-3 text-sm font-semibold text-white focus:not-sr-only focus:fixed focus:left-4 focus:top-4">Skip to main content</a>

    <div class="flex min-h-screen flex-col">
        <x-site-header />

        @if (session('status'))
            <div data-flash class="fixed right-4 top-24 z-[75] flex max-w-sm items-start gap-3 rounded-xl border border-brand-200 bg-white p-4 shadow-lift animate-fade-in-up">
                <span class="mt-0.5 inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-mint-100 text-brand-800">
                    <x-icon name="check-circle" class="h-5 w-5" />
                </span>
                <p class="pt-1 text-sm leading-snug text-ink/75">{{ session('status') }}</p>
                <button type="button" data-dismiss class="ml-2 text-ink/35 transition hover:text-ink" aria-label="Dismiss">
                    <x-icon name="close" class="h-4 w-4" />
                </button>
            </div>
        @endif

        <main id="main-content" class="flex-1">
            @yield('content')
        </main>

        <x-site-footer />
    </div>

    <button type="button" data-back-to-top class="fixed bottom-6 right-6 z-40 inline-flex h-11 w-11 translate-y-4 items-center justify-center rounded-full bg-brand-800 text-white opacity-0 shadow-lift transition-all duration-300 hover:bg-brand-900 [&.is-visible]:translate-y-0 [&.is-visible]:opacity-100" aria-label="Back to top">
        <x-icon name="arrow-up" class="h-5 w-5" />
    </button>

    @stack('scripts')
</body>
</html>
