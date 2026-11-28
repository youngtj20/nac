@php
    $socials = collect([
        'facebook' => setting('social_facebook'),
        'x' => setting('social_x'),
        'linkedin' => setting('social_linkedin'),
        'instagram' => setting('social_instagram'),
        'youtube' => setting('social_youtube'),
    ])->filter();
@endphp

<footer class="relative overflow-hidden bg-brand-950 text-white">
    <div class="absolute inset-0 bg-grid opacity-40" aria-hidden="true"></div>
    <div class="absolute -right-28 -top-40 h-96 w-96 rounded-full bg-brand-700/30 blur-3xl" aria-hidden="true"></div>
    <div class="absolute -bottom-24 left-1/3 h-72 w-72 rounded-full bg-mint-400/10 blur-3xl" aria-hidden="true"></div>

    <div class="relative">
        <div class="border-b border-white/10">
            <div class="container-x flex flex-col gap-6 py-9 lg:flex-row lg:items-center lg:justify-between">
                <div class="max-w-xl">
                    <p class="text-[10.5px] font-bold uppercase tracking-[0.18em] text-mint-300">{{ content('global.newsletter_eyebrow') }}</p>
                    <h2 class="mt-2 font-display text-xl font-extrabold leading-snug tracking-[-0.02em]">{{ content('global.newsletter_heading') }}</h2>
                </div>
                <form action="{{ route('newsletter.store') }}" method="POST" class="w-full max-w-md">
                    @csrf
                    <div class="flex items-center gap-2 rounded-full border border-white/15 bg-white/[0.06] p-1.5 pl-5 focus-within:border-mint-300/60">
                        <input type="email" name="email" required placeholder="{{ content('global.newsletter_placeholder') }}" aria-label="Email address for newsletter" class="min-w-0 flex-1 bg-transparent py-1.5 text-sm text-white placeholder:text-white/35 focus:outline-none">
                        <button type="submit" class="inline-flex shrink-0 items-center gap-2 rounded-full bg-mint-300 px-4 py-2.5 text-[12.5px] font-semibold text-brand-950 transition hover:bg-mint-200">
                            {{ content('global.newsletter_button') }}
                            <x-icon name="arrow-right" class="h-4 w-4" />
                        </button>
                    </div>
                    <p class="mt-2.5 pl-2 text-[11px] text-white/35">{{ content('global.newsletter_note') }}</p>
                </form>
            </div>
        </div>

        <div class="container-x grid gap-10 py-14 lg:grid-cols-12">
            <div class="lg:col-span-4">
                <a href="{{ route('home') }}" class="flex items-center gap-3">
                    <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-full bg-white p-1 shadow-sm">
                        <img src="{{ content_image('global.logo') }}" alt="" class="h-full w-full object-contain" width="48" height="48">
                    </span>
                    <span>
                        <span class="block font-display text-[15px] font-extrabold leading-tight tracking-[-0.02em]">{{ content('global.brand_name') }}</span>
                        <span class="mt-1 block text-[9px] font-semibold uppercase tracking-[0.17em] text-white/40">{{ content('global.brand_parent') }}</span>
                    </span>
                </a>
                <p class="mt-4 text-[9.5px] font-semibold uppercase tracking-[0.16em] text-mint-300">{{ setting('tagline') }}</p>
                <p class="mt-3 max-w-sm text-[14.5px] leading-relaxed text-white/55">
                    {{ setting('footer_about', 'A unified national addressing framework that makes every property, street, business and community in Nigeria identifiable, accessible and connected.') }}
                </p>
                <div class="mt-6 flex flex-wrap items-center gap-2.5">
                    <a href="{{ route('address.lookup') }}" class="inline-flex items-center gap-2 rounded-full bg-mint-300 px-4 py-2.5 text-[11.5px] font-semibold text-brand-950 transition hover:bg-mint-200">
                        <x-icon name="map-pin" class="h-3.5 w-3.5" />
                        {{ content('global.footer_verify_label') }}
                    </a>
                    <a href="{{ setting('portal_url', '#') }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 rounded-full border border-white/15 px-4 py-2.5 text-[11.5px] font-semibold text-white/70 transition hover:border-white/35 hover:text-white">
                        {{ content('global.portal_label') }}
                        <x-icon name="external" class="h-3.5 w-3.5" />
                    </a>
                </div>
                @if ($socials->isNotEmpty())
                    <div class="mt-6 flex items-center gap-2.5">
                        @foreach ($socials as $network => $url)
                            <a href="{{ $url }}" target="_blank" rel="noopener" aria-label="{{ ucfirst($network) }}" class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-white/15 text-white/60 transition hover:border-mint-300/60 hover:text-mint-300">
                                <x-icon :name="$network" class="h-4 w-4" />
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="lg:col-span-2">
                <h3 class="text-[10px] font-bold uppercase tracking-[0.17em] text-mint-300">About NAC</h3>
                <ul class="mt-4 space-y-0.5">
                    <li><a href="{{ route('page.show', 'about') }}" class="footer-link">Overview</a></li>
                    <li><a href="{{ route('page.show', 'about') }}#vision" class="footer-link">Vision and mission</a></li>
                    <li><a href="{{ route('page.show', 'about') }}#history" class="footer-link">History</a></li>
                    <li><a href="{{ route('leadership.index') }}" class="footer-link">Leadership</a></li>
                    <li><a href="{{ route('page.show', 'about') }}#members" class="footer-link">Council members</a></li>
                    <li><a href="{{ route('page.show', 'governance') }}" class="footer-link">Governance</a></li>
                    <li><a href="{{ route('page.show', 'mandate') }}" class="footer-link">Our mandate</a></li>
                </ul>
            </div>

            <div class="lg:col-span-2">
                <h3 class="text-[10px] font-bold uppercase tracking-[0.17em] text-mint-300">Programmes</h3>
                <ul class="mt-4 space-y-0.5">
                    @foreach ($navProgrammes->take(6) as $programme)
                        <li><a href="{{ route('programmes.show', $programme) }}" class="footer-link">{{ $programme->title }}</a></li>
                    @endforeach
                    <li><a href="{{ route('programmes.index') }}" class="footer-link">All programmes</a></li>
                </ul>
            </div>

            <div class="lg:col-span-2">
                <h3 class="text-[10px] font-bold uppercase tracking-[0.17em] text-mint-300">Resources</h3>
                <ul class="mt-4 space-y-0.5">
                    <li><a href="{{ route('publications.index') }}" class="footer-link">Publications</a></li>
                    <li><a href="{{ route('page.show', 'address-standards') }}" class="footer-link">Standards</a></li>
                    <li><a href="{{ route('page.show', 'address-standards') }}#address-formats" class="footer-link">Address formats</a></li>
                    <li><a href="{{ route('page.show', 'digital-addressing') }}" class="footer-link">Digital addressing</a></li>
                    <li><a href="{{ route('states.index') }}" class="footer-link">States and LGAs</a></li>
                    <li><a href="{{ route('faqs.index') }}" class="footer-link">FAQs</a></li>
                    <li><a href="{{ route('page.show', 'stakeholders') }}" class="footer-link">Stakeholder engagement</a></li>
                    <li><a href="{{ route('page.show', 'capacity-building') }}" class="footer-link">Capacity building</a></li>
                </ul>
            </div>

            <div class="lg:col-span-2">
                <h3 class="text-[10px] font-bold uppercase tracking-[0.17em] text-mint-300">Contact</h3>
                <ul class="mt-4 space-y-3.5 text-[13.5px] text-white/55">
                    <li class="flex gap-3">
                        <x-icon name="map-pin" class="mt-0.5 h-4 w-4 shrink-0 text-white/30" />
                        <span>{{ setting('address') }}</span>
                    </li>
                    <li class="flex gap-3">
                        <x-icon name="phone" class="mt-0.5 h-4 w-4 shrink-0 text-white/30" />
                        <a href="tel:{{ preg_replace('/[^0-9+]/', '', setting('phone', '')) }}" class="hover:text-mint-300">{{ setting('phone') }}</a>
                    </li>
                    <li class="flex gap-3">
                        <x-icon name="mail" class="mt-0.5 h-4 w-4 shrink-0 text-white/30" />
                        <a href="mailto:{{ setting('email') }}" class="break-all hover:text-mint-300">{{ setting('email') }}</a>
                    </li>
                    <li class="flex gap-3">
                        <x-icon name="clock" class="mt-0.5 h-4 w-4 shrink-0 text-white/30" />
                        <span>{{ setting('hours') }}</span>
                    </li>
                </ul>
                <a href="{{ route('contact.show') }}" class="mt-5 inline-flex items-center gap-2 text-[11.5px] font-semibold text-mint-300 hover:text-white">
                    {{ content('global.footer_enquiry_label') }}
                    <x-icon name="arrow-right" class="h-3.5 w-3.5" />
                </a>
            </div>
        </div>

        <div class="border-t border-white/10">
            <div class="container-x flex flex-col gap-3 py-6 text-[11px] text-white/35 sm:flex-row sm:items-center sm:justify-between">
                <p>&copy; {{ date('Y') }} {{ content('global.copyright') }}</p>
                <div class="flex flex-wrap items-center gap-x-5 gap-y-2">
                    <a href="{{ route('page.show', 'privacy') }}" class="transition hover:text-mint-300">Privacy policy</a>
                    <a href="{{ route('page.show', 'terms') }}" class="transition hover:text-mint-300">Terms of use</a>
                    <a href="{{ route('page.show', 'accessibility') }}" class="transition hover:text-mint-300">Accessibility</a>
                    <span class="hidden text-white/20 sm:inline">|</span>
                    <span>{{ content('global.footer_legal') }}</span>
                </div>
            </div>
        </div>
    </div>
</footer>
