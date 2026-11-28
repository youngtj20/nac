@extends('layouts.app')

@section('title', 'Contact the Council')
@section('meta_description', 'Contact the National Addressing Council for general enquiries, state implementation, technical and GIS matters, partnerships, media, policy and data access.')

@section('content')
    <x-ui.page-hero
        :eyebrow="content('page.contact.eyebrow')"
        :title="content('page.contact.title')"
        :subtitle="content('page.contact.subtitle')"
        :image="content_image('page.contact.image')"
        :breadcrumbs="['Contact' => null]"
    />

    <section class="section">
        <div class="container-x grid gap-10 lg:grid-cols-12 lg:gap-14">
            <div class="space-y-4 lg:col-span-5">
                @foreach ([
                    ['Secretariat', 'map-pin', setting('address'), null],
                    ['Telephone', 'phone', setting('phone'), 'tel:'.preg_replace('/[^0-9+]/', '', setting('phone', ''))],
                    ['Email', 'mail', setting('email'), 'mailto:'.setting('email')],
                    ['Office hours', 'clock', setting('hours'), null],
                ] as [$label, $icon, $value, $url])
                    <div class="flex gap-4 rounded-xl border border-line bg-white p-4">
                        <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-mint-100 text-brand-800">
                            <x-icon :name="$icon" class="h-4.5 w-4.5" />
                        </span>
                        <div>
                            <p class="text-[10.5px] font-bold uppercase tracking-[0.12em] text-ink/40">{{ $label }}</p>
                            @if ($url)
                                <a href="{{ $url }}" class="mt-1 block text-[14px] font-semibold text-ink hover:text-brand-800">{{ $value }}</a>
                            @else
                                <p class="mt-1 text-[14px] font-medium leading-relaxed text-ink">{{ $value }}</p>
                            @endif
                        </div>
                    </div>
                @endforeach

                <div class="relative overflow-hidden rounded-xl bg-brand-950 p-6 text-white">
                    <div class="absolute inset-0 bg-grid opacity-40" aria-hidden="true"></div>
                    <div class="relative">
                        <div class="flex items-center justify-between">
                            <span class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-white/10 text-mint-300"><x-icon name="map-pin" class="h-5 w-5" /></span>
                            <span class="text-[9px] font-bold uppercase tracking-[0.14em] text-white/35">{{ content('contact.secretariat_label') }}</span>
                        </div>
                        <p class="mt-4 text-[14px] font-semibold leading-snug">{{ content('contact.visit_location') }}</p>
                        <p class="mt-1.5 text-[12.5px] leading-relaxed text-white/50">{{ content('contact.office_note') }}</p>
                        <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode(setting('address', 'Abuja, Nigeria')) }}" target="_blank" rel="noopener" class="mt-3.5 inline-flex items-center gap-1.5 text-[12.5px] font-semibold text-mint-300">
                            {{ content('contact.open_maps_label') }}
                            <x-icon name="external" class="h-3.5 w-3.5" />
                        </a>
                    </div>
                </div>

                <div class="rounded-xl border border-line bg-mint-50 p-5">
                    <p class="text-[11px] font-bold uppercase tracking-[0.12em] text-brand-700">{{ content('contact.enquiry_label') }}</p>
                    <div class="mt-3 flex flex-wrap gap-1.5">
                        @foreach ($categories as $category)
                            <span class="rounded-full border border-line bg-white px-2.5 py-1 text-[11px] font-medium text-ink/60">{{ $category }}</span>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="lg:col-span-7">
                <div class="rounded-xl border border-line bg-white p-6 shadow-soft sm:p-8">
                    <span class="eyebrow-pill">{{ content('contact.form_eyebrow') }}</span>
                    <h2 class="display-3 mt-3 text-ink">{{ content('contact.form_heading') }}</h2>
                    <p class="mt-2.5 text-[14px] leading-relaxed text-muted">{{ content('contact.form_intro') }}</p>

                    <form action="{{ route('contact.store') }}" method="POST" class="mt-7 grid gap-4 sm:grid-cols-2">
                        @csrf
                        <input type="text" name="website" tabindex="-1" autocomplete="off" class="hidden" aria-hidden="true">

                        <div>
                            <label for="name" class="form-label">Full name *</label>
                            <input id="name" name="name" type="text" value="{{ old('name') }}" required class="form-input" placeholder="Your full name">
                            @error('name') <p class="form-error">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="organisation" class="form-label">Organisation</label>
                            <input id="organisation" name="organisation" type="text" value="{{ old('organisation') }}" class="form-input" placeholder="Institution or organisation">
                            @error('organisation') <p class="form-error">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="email" class="form-label">Email address *</label>
                            <input id="email" name="email" type="email" value="{{ old('email') }}" required class="form-input" placeholder="you@example.com">
                            @error('email') <p class="form-error">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="phone" class="form-label">Telephone</label>
                            <input id="phone" name="phone" type="text" value="{{ old('phone') }}" class="form-input" placeholder="+234">
                            @error('phone') <p class="form-error">{{ $message }}</p> @enderror
                        </div>
                        <div class="sm:col-span-2">
                            <label for="category" class="form-label">Enquiry category *</label>
                            <select id="category" name="category" required class="form-select">
                                @foreach ($categories as $category)
                                    <option value="{{ $category }}" @selected(old('category', $selectedCategory) === $category)>{{ $category }}</option>
                                @endforeach
                            </select>
                            @error('category') <p class="form-error">{{ $message }}</p> @enderror
                        </div>
                        <div class="sm:col-span-2">
                            <label for="subject" class="form-label">Subject *</label>
                            <input id="subject" name="subject" type="text" value="{{ old('subject') }}" required class="form-input" placeholder="What is this enquiry about?">
                            @error('subject') <p class="form-error">{{ $message }}</p> @enderror
                        </div>
                        <div class="sm:col-span-2">
                            <label for="message" class="form-label">Message *</label>
                            <textarea id="message" name="message" required rows="6" class="form-textarea" placeholder="Please provide as much detail as possible.">{{ old('message') }}</textarea>
                            @error('message') <p class="form-error">{{ $message }}</p> @enderror
                        </div>
                        <div class="sm:col-span-2 flex flex-col gap-4 border-t border-line pt-5 sm:flex-row sm:items-center sm:justify-between">
                            <p class="max-w-md text-[11.5px] leading-relaxed text-ink/40">{{ content('contact.privacy_note') }} <a href="{{ route('page.show', 'privacy') }}" class="text-brand-700 underline underline-offset-2">privacy policy</a>.</p>
                            <button type="submit" class="btn-primary shrink-0">
                                {{ content('contact.submit_label') }}
                                <x-icon name="send" class="h-4 w-4" />
                            </button>
                        </div>
                    </form>
                </div>

                <div class="mt-4 grid gap-2.5 sm:grid-cols-3">
                    @foreach ([
                        [content('contact.media_label'), content('contact.media_email')],
                        [content('contact.partnership_label'), content('contact.partnership_email')],
                        [content('contact.data_label'), content('contact.data_email')],
                    ] as [$label, $email])
                        <a href="mailto:{{ $email }}" class="rounded-lg border border-line bg-mint-50 px-4 py-3 transition hover:border-brand-200 hover:bg-white">
                            <span class="block text-[10.5px] font-bold uppercase tracking-[0.1em] text-ink/40">{{ $label }}</span>
                            <span class="mt-1 block text-[12.5px] font-semibold text-brand-800">{{ $email }}</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endsection
