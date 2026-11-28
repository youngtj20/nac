@extends('layouts.app')

@section('title', 'Frequently Asked Questions')
@section('meta_description', 'Answers to common questions about the National Addressing System, addressing standards, property addresses, verification and stakeholder roles.')

@section('content')
    <x-ui.page-hero
        :eyebrow="content('page.faqs.eyebrow')"
        :title="content('page.faqs.title')"
        :subtitle="content('page.faqs.subtitle')"
        :image="content_image('page.faqs.image')"
        :breadcrumbs="['Resources' => null, 'FAQs' => null]"
    />

    <section class="section">
        <div class="container-x">
            <div class="grid gap-12 lg:grid-cols-12 lg:gap-16">
                <div class="lg:col-span-8">
                    <div class="no-scrollbar flex gap-2 overflow-x-auto border-b border-line pb-6">
                        <button type="button" data-faq-filter="all" aria-pressed="true" class="is-active shrink-0 rounded-full border border-line px-4 py-2 text-[13px] font-semibold text-ink/60 transition [&.is-active]:border-brand-700 [&.is-active]:bg-brand-700 [&.is-active]:text-white">All questions</button>
                        @foreach ($categories as $category)
                            <button type="button" data-faq-filter="{{ $category }}" aria-pressed="false" class="shrink-0 rounded-full border border-line px-4 py-2 text-[13px] font-semibold text-ink/60 transition [&.is-active]:border-brand-700 [&.is-active]:bg-brand-700 [&.is-active]:text-white">{{ $category }}</button>
                        @endforeach
                    </div>

                    <div class="mt-2">
                        @foreach ($faqs as $faq)
                            <details data-faq-item="{{ $faq->category }}" class="group border-b border-line py-5">
                                <summary class="flex cursor-pointer list-none items-start justify-between gap-6 [&::-webkit-details-marker]:hidden">
                                    <span>
                                        <span class="mb-1.5 block text-[10px] font-semibold uppercase tracking-[0.12em] text-brand-500">{{ $faq->category }}</span>
                                        <span class="font-display text-[16px] font-semibold leading-snug text-brand-950">{{ $faq->question }}</span>
                                    </span>
                                    <span class="mt-1 inline-flex h-7 w-7 shrink-0 items-center justify-center rounded-full border border-line text-brand-700 transition group-open:rotate-45 group-open:border-brand-700 group-open:bg-brand-700 group-open:text-white">
                                        <x-icon name="plus" class="h-3.5 w-3.5" />
                                    </span>
                                </summary>
                                <p class="mt-3 max-w-3xl pr-10 text-[15px] leading-relaxed text-ink/60">{{ $faq->answer }}</p>
                            </details>
                        @endforeach
                    </div>
                </div>

                <aside class="space-y-6 lg:col-span-4">
                    <div class="rounded-2xl border border-line bg-ivory p-6">
                        <span class="icon-tile bg-white"><x-icon name="help" class="h-5 w-5" /></span>
                        <h2 class="mt-4 font-display text-[1.05rem] font-semibold text-brand-950">{{ content('faqs.help_heading') }}</h2>
                        <p class="mt-2 text-[14px] leading-relaxed text-ink/55">{{ content('faqs.help_body') }}</p>
                        <a href="{{ route('contact.show') }}" class="btn-primary btn-sm mt-4">{{ content('faqs.help_cta') }}</a>
                    </div>

                    <div class="rounded-2xl border border-line bg-white p-6">
                        <p class="text-[12px] font-semibold uppercase tracking-[0.16em] text-brand-600">{{ content('faqs.links_label') }}</p>
                        <ul class="mt-4 space-y-1 text-[13.5px]">
                            <li><a href="{{ route('address.lookup') }}" class="flex items-center justify-between rounded-lg px-2 py-2.5 text-ink/65 transition hover:bg-brand-50 hover:text-brand-800">Address verification <x-icon name="arrow-right" class="h-3.5 w-3.5" /></a></li>
                            <li><a href="{{ route('page.show', 'address-standards') }}" class="flex items-center justify-between rounded-lg px-2 py-2.5 text-ink/65 transition hover:bg-brand-50 hover:text-brand-800">Address standards <x-icon name="arrow-right" class="h-3.5 w-3.5" /></a></li>
                            <li><a href="{{ route('publications.index') }}" class="flex items-center justify-between rounded-lg px-2 py-2.5 text-ink/65 transition hover:bg-brand-50 hover:text-brand-800">Publications <x-icon name="arrow-right" class="h-3.5 w-3.5" /></a></li>
                        </ul>
                    </div>
                </aside>
            </div>
        </div>
    </section>
@endsection
