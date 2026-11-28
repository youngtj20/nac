@extends('layouts.app')

@section('title', $post->title)
@section('meta_description', excerpt_text($post->excerpt ?: $post->body, 155))
@if ($post->featured_image)
    @section('og_image', media_url($post->featured_image))
@endif

@section('content')
    <x-ui.page-hero
        :eyebrow="$post->category?->name ?? content('page.news.article_eyebrow')"
        :title="$post->title"
        :subtitle="$post->excerpt"
        :image="media_url($post->featured_image)"
        :breadcrumbs="['News & Media' => route('news.index'), 'Article' => null]"
        :meta="[
            ['icon' => 'calendar', 'text' => ($post->published_at ?? $post->created_at)?->format('d F Y')],
            ['icon' => 'clock', 'text' => $post->reading_time.' min read'],
            ['icon' => 'eye', 'text' => number_format($post->views).' views'],
        ]"
    />

    <section class="section">
        <div class="container-x grid gap-12 lg:grid-cols-12 lg:gap-16">
            <article class="lg:col-span-8">
                <div class="prose-nac">
                    {!! safe_html($post->body) !!}
                </div>

                <div class="mt-12 flex flex-col gap-5 border-t border-line pt-7 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex items-center gap-3">
                        @php $authorName = ($post->author?->name && $post->author->name !== 'System Administrator') ? $post->author->name : 'National Addressing Council'; @endphp
                        <span class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-brand-800 font-display text-[12px] font-semibold text-white">{{ initials($authorName) }}</span>
                        <div>
                            <p class="text-[14px] font-semibold text-brand-950">{{ $authorName }}</p>
                            <p class="text-[12px] text-ink/40">Corporate Communications</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-[12px] font-semibold uppercase tracking-[0.12em] text-ink/35">Share</span>
                        @php $shareUrl = urlencode(request()->fullUrl()); $shareTitle = urlencode($post->title); @endphp
                        <a href="https://x.com/intent/tweet?url={{ $shareUrl }}&text={{ $shareTitle }}" target="_blank" rel="noopener" aria-label="Share on X" class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-line text-ink/50 transition hover:border-brand-600 hover:text-brand-700">
                            <x-icon name="x" class="h-3.5 w-3.5" />
                        </a>
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}" target="_blank" rel="noopener" aria-label="Share on Facebook" class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-line text-ink/50 transition hover:border-brand-600 hover:text-brand-700">
                            <x-icon name="facebook" class="h-3.5 w-3.5" />
                        </a>
                        <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ $shareUrl }}" target="_blank" rel="noopener" aria-label="Share on LinkedIn" class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-line text-ink/50 transition hover:border-brand-600 hover:text-brand-700">
                            <x-icon name="linkedin" class="h-3.5 w-3.5" />
                        </a>
                    </div>
                </div>

                @if ($related->isNotEmpty())
                    <div class="mt-14">
                        <div class="flex items-end justify-between">
                            <h2 class="display-3 text-brand-950">Related stories</h2>
                            <a href="{{ route('news.index') }}" class="link-arrow">All news</a>
                        </div>
                        <div class="mt-6 grid gap-5 sm:grid-cols-3">
                            @foreach ($related as $item)
                                <a href="{{ route('news.show', $item) }}" class="group">
                                    <div class="overflow-hidden rounded-xl">
                                        <img src="{{ media_url($item->featured_image, asset('images/placeholder.svg')) }}" alt="{{ $item->title }}" class="aspect-[16/10] w-full object-cover transition duration-500 group-hover:scale-105" loading="lazy">
                                    </div>
                                    <p class="mt-3 text-[11.5px] font-semibold uppercase tracking-[0.1em] text-brand-600">{{ $item->category?->name }}</p>
                                    <h3 class="mt-1 text-[14.5px] font-semibold leading-snug text-brand-950 group-hover:text-brand-700">{{ $item->title }}</h3>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </article>

            <aside class="space-y-6 lg:col-span-4">
                <div class="rounded-2xl border border-line bg-white p-6">
                        <p class="text-[12px] font-semibold uppercase tracking-[0.16em] text-brand-600">Search</p>
                    <form action="{{ route('search.index') }}" method="GET" class="mt-4 flex items-center gap-2 rounded-xl border border-line bg-white px-4 py-2.5 focus-within:border-brand-500">
                        <x-icon name="search" class="h-4 w-4 text-ink/35" />
                            <input type="search" name="q" placeholder="Search the website" class="w-full bg-transparent text-[14px] focus:outline-none" aria-label="Search">
                    </form>
                </div>

                <div class="rounded-2xl border border-line bg-white p-6">
                        <p class="text-[12px] font-semibold uppercase tracking-[0.16em] text-brand-600">Recent news</p>
                    <div class="mt-5 space-y-4">
                        @foreach ($recent as $item)
                            <a href="{{ route('news.show', $item) }}" class="group flex gap-3">
                                <img src="{{ media_url($item->featured_image, asset('images/placeholder.svg')) }}" alt="" class="h-16 w-16 shrink-0 rounded-lg object-cover" loading="lazy">
                                <span class="min-w-0">
                                    <span class="block text-[11px] font-semibold uppercase tracking-[0.08em] text-brand-600">{{ $item->published_at?->format('d M Y') }}</span>
                                    <span class="mt-1 line-clamp-2 block text-[14px] font-medium leading-snug text-brand-950 group-hover:text-brand-700">{{ $item->title }}</span>
                                </span>
                            </a>
                        @endforeach
                    </div>
                </div>

                <div class="relative overflow-hidden rounded-2xl bg-brand-900 p-6 text-white">
                    <div class="absolute inset-0 bg-grid opacity-50" aria-hidden="true"></div>
                    <div class="relative">
                        <span class="inline-flex h-10 w-10 items-center justify-center rounded-lg bg-white/10 text-mint-300"><x-icon name="mail" class="h-5 w-5" /></span>
                        <h3 class="mt-4 font-display text-[1.05rem] font-semibold">Get Council updates by email</h3>
                        <p class="mt-2 text-[14px] leading-relaxed text-white/55">Programme news, policy updates and new publications.</p>
                        <form action="{{ route('newsletter.store') }}" method="POST" class="mt-4">
                            @csrf
                            <input type="email" name="email" required placeholder="Your email address" class="w-full rounded-lg border border-white/15 bg-white/10 px-3.5 py-2.5 text-[14px] text-white placeholder:text-white/35 focus:border-mint-300/60 focus:outline-none">
                            <button type="submit" class="mt-2.5 w-full rounded-lg bg-mint-300 py-2.5 text-[13px] font-semibold text-brand-950 transition hover:bg-mint-200">Subscribe</button>
                        </form>
                    </div>
                </div>
            </aside>
        </div>
    </section>
@endsection
