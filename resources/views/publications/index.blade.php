@extends('layouts.app')

@section('title', 'Publications and Resources')
@section('meta_description', 'Download policies, the national addressing standard, guidelines, technical guidance, reports and awareness materials.')

@section('content')
    <x-ui.page-hero
        :eyebrow="content('page.publications.eyebrow')"
        :title="content('page.publications.title')"
        :subtitle="content('page.publications.subtitle')"
        :image="content_image('page.publications.image')"
        :breadcrumbs="['Resources' => null, 'Publications' => null]"
    />

    <section class="section">
        <div class="container-x">
            <div class="flex flex-col gap-6 rounded-2xl border border-line bg-ivory p-6 lg:flex-row lg:items-end lg:justify-between">
                <form action="{{ route('publications.index') }}" method="GET" class="flex flex-1 flex-col gap-4 sm:flex-row sm:items-end">
                    <div class="flex-1">
                        <label for="q" class="form-label">Search publications</label>
                        <div class="flex items-center gap-2 rounded-xl border border-line bg-white px-4 py-3 focus-within:border-brand-500">
                            <x-icon name="search" class="h-4 w-4 text-ink/35" />
                            <input id="q" type="search" name="q" value="{{ request('q') }}" placeholder="Title or keyword" class="w-full bg-transparent text-[14.5px] focus:outline-none">
                        </div>
                    </div>
                    <div class="sm:w-56">
                        <label for="category" class="form-label">Category</label>
                        <select id="category" name="category" class="form-select !py-3">
                            <option value="">All categories</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category }}" @selected(request('category') === $category)>{{ $category }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn-primary sm:w-auto">Filter results</button>
                </form>
                @if (request()->filled('q') || request()->filled('category'))
                        <a href="{{ route('publications.index') }}" class="text-[13px] font-semibold text-brand-700 hover:text-brand-900">Clear filters</a>
                @endif
            </div>

            <div class="mt-8 flex items-center justify-between border-b border-line pb-4">
                    <p class="text-[13px] text-ink/45">{{ $publications->total() }} {{ Str::plural('document', $publications->total()) }} available</p>
                <p class="hidden items-center gap-2 text-[11.5px] text-ink/40 sm:flex"><x-icon name="lock" class="h-3.5 w-3.5" /> Free and open access</p>
            </div>

            @if ($publications->isEmpty())
                <div class="mt-12 rounded-2xl border border-dashed border-line py-20 text-center">
                    <x-icon name="document" class="mx-auto h-10 w-10 text-ink/20" />
                    <p class="mt-4 font-display text-lg font-semibold text-brand-950">No publications found</p>
                    <p class="mt-1 text-sm text-ink/45">Try a different search term or clear the filters.</p>
                </div>
            @else
                <div class="mt-2 divide-y divide-line">
                    @foreach ($publications as $publication)
                        <div class="group flex flex-col gap-4 py-6 sm:flex-row sm:items-start">
                            <span class="inline-flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-700">
                                <x-icon name="document" class="h-6 w-6" />
                            </span>
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-x-3 gap-y-1.5 text-[10.5px] font-semibold uppercase tracking-[0.1em]">
                                    <span class="text-brand-600">{{ $publication->category }}</span>
                                    <span class="h-1 w-1 rounded-full bg-mint-400"></span>
                                    <span class="text-ink/40">{{ $publication->published_at?->format('F Y') }}</span>
                                    <span class="h-1 w-1 rounded-full bg-mint-400"></span>
                                    <span class="text-ink/40">{{ format_bytes($publication->file_size) }}</span>
                                    <span class="h-1 w-1 rounded-full bg-mint-400"></span>
                                    <span class="text-ink/40">{{ number_format($publication->downloads) }} downloads</span>
                                </div>
                                <h2 class="mt-1.5 font-display text-[1.05rem] font-semibold leading-snug text-brand-950">
                                    <a href="{{ route('publications.download', $publication) }}" class="transition-colors group-hover:text-brand-700">{{ $publication->title }}</a>
                                </h2>
                                <p class="mt-1.5 max-w-3xl text-[14.5px] leading-relaxed text-ink/50">{{ $publication->description }}</p>
                            </div>
                            <a href="{{ route('publications.download', $publication) }}" class="inline-flex shrink-0 items-center gap-2 self-start rounded-full border border-brand-200 bg-white px-4 py-2.5 text-[13px] font-semibold text-brand-700 transition hover:border-brand-600 hover:bg-brand-700 hover:text-white">
                                <x-icon name="download" class="h-4 w-4" />
                                Download
                            </a>
                        </div>
                    @endforeach
                </div>

                <div class="pagination-wrap mt-10">
                    {{ $publications->links() }}
                </div>
            @endif
        </div>
    </section>

    <section class="border-t border-line bg-ivory py-12">
        <div class="container-x flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-start gap-4">
                <span class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-white text-brand-700 shadow-soft"><x-icon name="book" class="h-5 w-5" /></span>
                <div>
                    <p class="text-[14px] font-semibold text-brand-950">{{ content('publications.note_heading') }}</p>
                    <p class="mt-1 text-[13.5px] text-ink/50">{{ content('publications.note_body') }}</p>
                </div>
            </div>
            <a href="{{ route('contact.show') }}" class="btn-outline btn-sm self-start">{{ content('publications.note_cta') }}</a>
        </div>
    </section>
@endsection
