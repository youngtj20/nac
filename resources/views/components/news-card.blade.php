@props(['post', 'featured' => false])

@php
    $image = media_url($post->featured_image, asset('images/placeholder.svg'));
    $date = $post->published_at ?? $post->created_at;
@endphp

@if ($featured)
    <article class="group relative overflow-hidden rounded-2xl bg-navy-900 shadow-soft">
        <a href="{{ route('news.show', $post) }}" class="absolute inset-0 z-20" aria-label="{{ $post->title }}"></a>
        <div class="aspect-[16/10] w-full overflow-hidden">
            <img src="{{ $image }}" alt="{{ $post->title }}" class="h-full w-full object-cover opacity-90 transition duration-700 group-hover:scale-[1.03] group-hover:opacity-80" loading="lazy">
        </div>
        <div class="absolute inset-0 bg-gradient-to-t from-navy-900 via-navy-900/55 to-transparent"></div>
        <div class="absolute inset-x-0 bottom-0 p-6 sm:p-7">
            <div class="flex flex-wrap items-center gap-3">
                @if ($post->category)
                    <span class="badge bg-mint-300 text-brand-950">{{ $post->category->name }}</span>
                @endif
                <span class="text-[12px] text-white/60">{{ $date?->format('d M Y') }}</span>
                <span class="h-1 w-1 rounded-full bg-mint-300"></span>
                <span class="text-[12px] text-white/45">{{ $post->reading_time }} min read</span>
            </div>
            <h3 class="mt-3.5 max-w-2xl font-display text-xl font-extrabold leading-snug tracking-[-0.02em] text-white group-hover:text-mint-200 sm:text-[1.45rem]">
                {{ $post->title }}
            </h3>
            @if ($post->excerpt)
                <p class="mt-2.5 hidden max-w-xl text-[15px] leading-relaxed text-white/55 sm:block">{{ excerpt_text($post->excerpt, 160) }}</p>
            @endif
            <span class="mt-4 inline-flex items-center gap-2 text-[13px] font-semibold text-mint-300">
                Read story
                <x-icon name="arrow-right" class="h-3.5 w-3.5 transition-transform group-hover:translate-x-0.5" />
            </span>
        </div>
    </article>
@else
    <article class="group relative flex gap-4 border-b border-line pb-5 last:border-0 last:pb-0">
        <a href="{{ route('news.show', $post) }}" class="relative block h-[86px] w-[86px] shrink-0 overflow-hidden rounded-lg bg-mint-50">
            <img src="{{ $image }}" alt="{{ $post->title }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-105" loading="lazy">
        </a>
        <div class="min-w-0">
            <div class="flex flex-wrap items-center gap-2 text-[11px] text-ink/45">
                @if ($post->category)
                    <span class="font-bold uppercase tracking-[0.08em] text-brand-700">{{ $post->category->name }}</span>
                @endif
                <span class="h-1 w-1 rounded-full bg-mint-400"></span>
                <span>{{ $date?->format('d M Y') }}</span>
            </div>
            <h3 class="mt-1.5 text-[15.5px] font-bold leading-snug text-ink transition-colors group-hover:text-brand-800">
                <a href="{{ route('news.show', $post) }}" class="line-clamp-2">{{ $post->title }}</a>
            </h3>
            <p class="mt-1.5 line-clamp-2 text-[15px] leading-relaxed text-muted">{{ excerpt_text($post->excerpt, 105) }}</p>
        </div>
    </article>
@endif
