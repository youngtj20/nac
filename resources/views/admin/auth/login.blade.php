<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Secure sign-in — NAC CMS</title>
    <meta name="robots" content="noindex, nofollow">
    <link rel="icon" type="image/png" href="{{ content_image('global.favicon') }}">
    <link rel="apple-touch-icon" href="{{ content_image('global.favicon') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-mint-50 font-sans text-ink antialiased">
    <div class="min-h-screen lg:grid lg:grid-cols-[1.02fr_1fr]">
        {{-- Institutional panel --}}
        <aside class="relative hidden overflow-hidden bg-brand-950 text-white lg:flex lg:flex-col">
            <img src="{{ content_image('global.login_background') }}" alt="" class="absolute inset-0 h-full w-full object-cover opacity-25">
            <div class="absolute inset-0 bg-gradient-to-br from-brand-950 via-brand-950/95 to-brand-900/80" aria-hidden="true"></div>
            <div class="absolute inset-0 bg-grid opacity-30" aria-hidden="true"></div>
            <div class="absolute -right-28 top-1/4 h-96 w-96 rounded-full bg-mint-300/10 blur-3xl" aria-hidden="true"></div>
            <div class="absolute -bottom-24 -left-20 h-80 w-80 rounded-full bg-brand-600/20 blur-3xl" aria-hidden="true"></div>

            <div class="relative flex flex-1 flex-col px-10 py-9 xl:px-16 xl:py-12">
                <div class="flex items-center justify-between gap-4">
                    <a href="{{ route('home') }}" class="group flex items-center gap-3.5">
                        <span class="flex h-[58px] w-[58px] shrink-0 items-center justify-center rounded-full bg-white p-1 shadow-sm transition-transform duration-300 group-hover:scale-105">
                            <img src="{{ content_image('global.logo') }}" alt="" class="h-full w-full object-contain" width="58" height="58">
                        </span>
                        <span>
                            <span class="block font-display text-[16px] font-extrabold tracking-[-0.02em]">{{ content('global.brand_name') }}</span>
                            <span class="mt-1 block text-[11px] font-semibold uppercase tracking-[0.14em] text-white/40">The Presidency · Federal Republic of Nigeria</span>
                        </span>
                    </a>
                    <span class="hidden items-center gap-2 rounded-full bg-red-600 px-3.5 py-2 text-[12px] font-bold uppercase tracking-[0.09em] text-white shadow-sm xl:inline-flex">
                        <span class="h-1.5 w-1.5 rounded-full bg-white"></span>
                        Secure area
                    </span>
                </div>

                <div class="my-auto max-w-[530px] py-12">
                    <span class="eyebrow-pill !bg-white/10 !text-[12px] !text-mint-300">Secure administration</span>
                    <h1 class="mt-5 font-display text-[2.45rem] font-extrabold leading-[1.06] tracking-[-0.04em] text-white xl:text-[3rem]">
                        The Council's public information, managed in one place.
                    </h1>
                    <p class="mt-5 max-w-lg text-[16px] leading-relaxed text-white/55">
                        Publish institutional updates, maintain standards and publications, and respond to enquiries from citizens and stakeholders through a single secure workspace.
                    </p>

                    <div class="mt-9 space-y-2.5">
                        @foreach ([
                            ['newspaper', 'Publish and update', 'News, statements, standards and publications.'],
                            ['map', 'Coordinate coverage', 'State profiles, programmes and implementation updates.'],
                            ['inbox', 'Manage engagement', 'Enquiries, stakeholder interest and newsletter subscribers.'],
                        ] as [$icon, $title, $text])
                            <div class="flex items-start gap-3.5 rounded-xl border border-white/10 bg-white/[0.045] px-4 py-3.5 backdrop-blur-sm">
                                <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-white/10 text-mint-300">
                                    <x-icon :name="$icon" class="h-[18px] w-[18px]" />
                                </span>
                                <div>
                                    <p class="text-[14px] font-semibold text-white">{{ $title }}</p>
                                    <p class="mt-0.5 text-[13px] leading-relaxed text-white/45">{{ $text }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="relative">
                    <div class="flex items-center gap-3">
                        <span class="h-px w-8 bg-mint-300/70"></span>
                        <p class="text-[11.5px] font-semibold uppercase tracking-[0.14em] text-mint-300">One Nation. One Standard. Every Location Identifiable.</p>
                    </div>
                    <div class="mt-4 flex flex-wrap items-center gap-x-5 gap-y-2 text-[12px] text-white/35">
                        <span>&copy; {{ date('Y') }} National Addressing Council</span>
                        <a href="{{ route('home') }}" class="transition hover:text-white/60">Official website</a>
                        <a href="mailto:secretariat@nac.gov.ng" class="transition hover:text-white/60">Secretariat support</a>
                    </div>
                </div>
            </div>
        </aside>

        {{-- Sign-in panel --}}
        <main class="relative flex min-h-screen flex-col overflow-hidden">
            <div class="pointer-events-none absolute inset-0 bg-contour opacity-60" aria-hidden="true"></div>
            <div class="pointer-events-none absolute -right-24 top-0 h-80 w-80 rounded-full bg-mint-200/50 blur-3xl" aria-hidden="true"></div>

            <div class="relative flex flex-1 flex-col px-5 py-5 sm:px-8 lg:px-12 lg:py-8">
                <div class="mx-auto flex w-full max-w-[430px] items-center justify-between gap-4">
                    <a href="{{ route('home') }}" class="flex items-center gap-2.5 lg:hidden">
                        <img src="{{ content_image('global.logo') }}" alt="" class="h-10 w-10 shrink-0" width="40" height="40">
                        <span class="leading-tight">
                            <span class="block whitespace-nowrap font-display text-[13px] font-extrabold text-brand-900 sm:text-[14px]">{{ content('global.brand_name') }}</span>
                            <span class="mt-0.5 block text-[10px] font-semibold uppercase tracking-[0.1em] text-ink/40">The Presidency</span>
                        </span>
                    </a>
                    <p class="hidden text-[12px] font-semibold uppercase tracking-[0.12em] text-ink/40 lg:block">Administration</p>
                    <a href="{{ route('home') }}" class="inline-flex shrink-0 items-center gap-1.5 whitespace-nowrap text-[13px] font-semibold text-ink/50 transition hover:text-brand-800">
                        <span class="hidden sm:inline">Return to website</span>
                        <span class="sm:hidden">Website</span>
                        <x-icon name="arrow-up-right" class="h-3.5 w-3.5" />
                    </a>
                </div>

                <div class="mx-auto flex w-full max-w-[430px] flex-1 flex-col justify-center py-9">
                    <span class="inline-flex w-fit items-center gap-2 rounded-full border border-brand-200 bg-white px-3.5 py-2 text-[12px] font-bold uppercase tracking-[0.08em] text-brand-800">
                        <x-icon name="lock" class="h-3 w-3" />
                        Authorised access
                    </span>
                    <h1 class="mt-4 font-display text-[2.15rem] font-extrabold leading-[1.08] tracking-[-0.04em] text-ink">Sign in to the CMS</h1>
                    <p class="mt-2.5 text-[16px] leading-relaxed text-muted">Use the credentials issued by the Council's IT team to access the administration area.</p>

                    @if ($errors->any())
                        <div role="alert" class="mt-5 flex items-start gap-3 rounded-xl border border-red-200 bg-red-50 px-4 py-3.5">
                            <x-icon name="alert" class="mt-0.5 h-4 w-4 shrink-0 text-red-600" />
                            <p class="text-[13px] font-medium leading-relaxed text-red-700">{{ $errors->first() }}</p>
                        </div>
                    @endif

                    <form action="{{ route('admin.login.store') }}" method="POST" class="mt-6">
                        @csrf
                        <div class="rounded-2xl border border-line bg-white p-5 shadow-soft sm:p-6">
                            <div>
                                <label for="email" class="admin-label">Official email address</label>
                                <div class="relative">
                                    <span class="pointer-events-none absolute inset-y-0 left-0 flex w-11 items-center justify-center text-ink/30">
                                        <x-icon name="mail" class="h-[17px] w-[17px]" />
                                    </span>
                                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="name@nac.gov.ng" class="admin-input !py-3 !pl-11 {{ $errors->has('email') ? '!border-red-300' : '' }}">
                                </div>
                                @error('email')
                                    <p class="mt-1.5 text-[12px] font-medium text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="mt-4">
                                <label for="password" class="admin-label">Password</label>
                                <div class="relative">
                                    <span class="pointer-events-none absolute inset-y-0 left-0 flex w-11 items-center justify-center text-ink/30">
                                        <x-icon name="lock" class="h-[17px] w-[17px]" />
                                    </span>
                                    <input id="password" name="password" type="password" required autocomplete="current-password" placeholder="Enter your password" class="admin-input !py-3 !pl-11 !pr-12 {{ $errors->has('password') ? '!border-red-300' : '' }}">
                                    <button type="button" data-password-toggle aria-label="Show password" aria-pressed="false" class="absolute inset-y-0 right-0 flex w-11 items-center justify-center rounded-r-lg text-ink/35 transition hover:text-brand-800">
                                        <x-icon name="eye" data-eye class="h-[17px] w-[17px]" />
                                        <x-icon name="eye-off" data-eye-off class="hidden h-[17px] w-[17px]" />
                                    </button>
                                </div>
                                @error('password')
                                    <p class="mt-1.5 text-[12px] font-medium text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="mt-4 flex items-center justify-between gap-3">
                                <label class="flex cursor-pointer items-center gap-2 text-[14px] text-ink/55">
                                    <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-line text-brand-700 focus:ring-brand-600">
                                    Keep me signed in
                                </label>
                                <a href="mailto:secretariat@nac.gov.ng?subject=CMS%20access%20request" class="text-[13px] font-semibold text-brand-800 transition hover:text-brand-950">Need help?</a>
                            </div>

                            <button type="submit" class="btn-primary mt-5 w-full !py-3.5">
                                Sign in securely
                                <x-icon name="arrow-right" class="h-4 w-4" />
                            </button>
                        </div>
                    </form>

                    <div class="mt-4 flex flex-wrap items-center justify-center gap-x-4 gap-y-2 text-[12px] text-ink/40">
                        <span class="inline-flex items-center gap-1.5"><x-icon name="lock" class="h-3.5 w-3.5 text-brand-600" /> Session protected</span>
                        <span class="inline-flex items-center gap-1.5"><x-icon name="shield" class="h-3.5 w-3.5 text-brand-600" /> Role-based access</span>
                        <span class="inline-flex items-center gap-1.5"><x-icon name="clock" class="h-3.5 w-3.5 text-brand-600" /> Rate-limited sign-in</span>
                    </div>

                    @if (app()->environment('local'))
                        <details class="group mt-5 rounded-xl border border-dashed border-slate-300 bg-white/65">
                            <summary class="flex cursor-pointer list-none items-center justify-between gap-3 px-4 py-3 text-[12.5px] font-semibold text-ink/55">
                                <span class="inline-flex items-center gap-2"><x-icon name="key" class="h-4 w-4 text-brand-600" /> Local demo credentials</span>
                                <x-icon name="chevron-down" class="h-3.5 w-3.5 text-ink/35 transition group-open:rotate-180" />
                            </summary>
                            <div class="border-t border-slate-200 px-4 py-3">
                                <p class="text-[12px] text-ink/40">Select a credential set to fill the form.</p>
                                <div class="mt-2 space-y-1.5">
                                    @foreach ([
                                        ['Administrator', 'admin@nac.gov.ng', 'Admin@12345'],
                                        ['Editor', 'editor@nac.gov.ng', 'Editor@12345'],
                                    ] as [$role, $email, $password])
                                        <button type="button" data-demo-user="{{ $email }}" data-demo-password="{{ $password }}" class="flex w-full flex-col items-start gap-1 rounded-lg border border-line bg-white px-3 py-2 text-left transition hover:border-brand-300 hover:bg-mint-50 sm:flex-row sm:items-center sm:justify-between sm:gap-3">
                                            <span class="text-[12.5px] font-semibold text-ink/70">{{ $role }}</span>
                                            <span class="font-mono text-[11.5px] text-ink/45">{{ $email }} / {{ $password }}</span>
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                        </details>
                    @endif

                    <p class="mt-5 text-center text-[12px] leading-relaxed text-ink/35">Authorised personnel only. Access is monitored and rate-limited.</p>
                </div>

                <div class="mx-auto flex w-full max-w-[430px] flex-wrap items-center justify-between gap-2 border-t border-line/80 py-4 text-[12px] text-ink/35">
                    <span>&copy; {{ date('Y') }} National Addressing Council</span>
                    <div class="flex items-center gap-3">
                        <a href="{{ route('page.show', 'privacy') }}" class="transition hover:text-brand-800">Privacy</a>
                        <a href="{{ route('page.show', 'accessibility') }}" class="transition hover:text-brand-800">Accessibility</a>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        (() => {
            const password = document.getElementById('password');
            const toggle = document.querySelector('[data-password-toggle]');
            const eye = toggle?.querySelector('[data-eye]');
            const eyeOff = toggle?.querySelector('[data-eye-off]');

            toggle?.addEventListener('click', () => {
                const show = password.type === 'password';
                password.type = show ? 'text' : 'password';
                toggle.setAttribute('aria-pressed', String(show));
                toggle.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
                eye?.classList.toggle('hidden', show);
                eyeOff?.classList.toggle('hidden', !show);
                password.focus();
            });

            document.querySelectorAll('[data-demo-user]').forEach((button) => {
                button.addEventListener('click', () => {
                    const email = document.getElementById('email');
                    email.value = button.getAttribute('data-demo-user');
                    password.value = button.getAttribute('data-demo-password');
                    email.dispatchEvent(new Event('input', { bubbles: true }));
                    password.dispatchEvent(new Event('input', { bubbles: true }));
                    email.focus();
                });
            });
        })();
    </script>
</body>
</html>
