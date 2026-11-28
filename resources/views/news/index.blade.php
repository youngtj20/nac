@extends('layouts.app')

@section('title', 'News & Media')
@section('meta_description', 'Council news, national addressing programme updates, state implementation, press releases, events and stakeholder engagements.')

@section('content')
    <x-ui.page-hero
        :eyebrow="content('page.news.eyebrow')"
        :title="content('page.news.title')"
        :subtitle="content('page.news.subtitle')"
        :image="content_image('page.news.image')"
        :breadcrumbs="['News & Media' => null]"
    />

    <section class="section">
        <div class="container-x">
            <div class="flex flex-col gap-5 border-b border-line pb-7 sm:flex-row sm:items-center sm:justify-between">
                <div class="no-scrollbar flex gap-2 overflow-x-auto">
                    <a href="{{ route('news.index') }}" class="shrink-0 rounded-full border px-4 py-2 text-[13px] font-semibold transition {{ ! request('category') ? 'border-brand-700 bg-brand-700 text-white' : 'border-line bg-white text-ink/60 hover:border-brand-300 hover:text-brand-800' }}">All news</a>
                    @foreach ($categories as $item)
                        @if ($item->posts_count > 0)
                            <a href="{{ route('news.index', ['category' => $item->slug]) }}" class="shrink-0 rounded-full border px-4 py-2 text-[13px] font-semibold transition {{ request('category') === $item->slug ? 'border-brand-700 bg-brand-700 text-white' : 'border-line bg-white text-ink/60 hover:border-brand-300 hover:text-brand-800' }}">
                                {{ $item->name }}
                            </a>
                        @endif
                    @endforeach
                </div>
                <p class="shrink-0 text-[13px] text-ink/40">{{ $posts->total() }} {{ Str::plural('article', $posts->total()) }}</p>
            </div>

            @if ($posts->isEmpty())
                <div class="mt-14 rounded-2xl border border-dashed border-line py-20 text-center">
                    <x-icon name="newspaper" class="mx-auto h-10 w-10 text-ink/20" />
                    <p class="mt-4 font-display text-lg font-semibold text-brand-950">No articles found</p>
                    <p class="mt-1 text-sm text-ink/45">Please check back soon or browse all news.</p>
                </div>
            @else
                <div class="mt-10 grid gap-7 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($posts as $post)
                        @php $image = media_url($post->featured_image, asset('images/placeholder.svg')); @endphp
                        <article class="group reveal flex flex-col overflow-hidden rounded-2xl border border-line bg-white transition-all duration-300 hover:-translate-y-1 hover:shadow-lift">
                            <a href="{{ route('news.show', $post) }}" class="relative block aspect-[16/10] overflow-hidden bg-brand-50">
                                <img src="{{ $image }}" alt="{{ $post->title }}" class="h-full w-full object-cover transition duration-700 group-hover:scale-[1.04]" loading="lazy">
                                @if ($post->category)
                                    <span class="absolute left-4 top-4 badge bg-white/95 text-brand-800 shadow-soft">{{ $post->category->name }}</span>
                                @endif
                            </a>
                            <div class="flex flex-1 flex-col p-6">
                                <div class="flex items-center gap-2.5 text-[11px] text-ink/40">
                                    <x-icon name="calendar" class="h-3.5 w-3.5" />
                                    <span>{{ ($post->published_at ?? $post->created_at)?->format('d M Y') }}</span>
                                    <span class="h-1 w-1 rounded-full bg-mint-400"></span>
                                    <span>{{ $post->reading_time }} min read</span>
                                </div>
                                <h2 class="mt-3 font-display text-[1.02rem] font-semibold leading-snug text-brand-950">
                                    <a href="{{ route('news.show', $post) }}" class="transition-colors group-hover:text-brand-700">{{ $post->title }}</a>
                                </h2>
                                <p class="mt-3 line-clamp-3 flex-1 text-[14.5px] leading-relaxed text-ink/50">{{ excerpt_text($post->excerpt, 150) }}</p>
                                <span class="mt-5 inline-flex items-center gap-2 text-[13px] font-semibold text-brand-700">
                                    Read story
                                    <x-icon name="arrow-right" class="h-3.5 w-3.5 transition-transform group-hover:translate-x-1" />
                                </span>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="pagination-wrap mt-12">
                    {{ $posts->links() }}
                </div>
            @endif
        </div>
    </section>
@endsection
