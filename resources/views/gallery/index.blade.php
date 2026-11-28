@extends('layouts.app')

@section('title', 'Photo Gallery')
@section('meta_description', 'Photographs from NAC summits, field programmes and stakeholder engagements across Nigeria.')

@section('content')
    <x-ui.page-hero
        :eyebrow="content('page.gallery.eyebrow')"
        :title="content('page.gallery.title')"
        :subtitle="content('page.gallery.subtitle')"
        :image="content_image('page.gallery.image')"
        :breadcrumbs="['Media' => null, 'Photo gallery' => null]"
    />

    <section class="section">
        <div class="container-x space-y-16">
            @forelse ($images->groupBy('album') as $album => $albumImages)
                <div>
                    <div class="flex items-end justify-between border-b border-line pb-4">
                        <div>
                            <p class="eyebrow text-brand-600">Album</p>
                            <h2 class="display-3 mt-3 text-brand-950">{{ $album }}</h2>
                        </div>
                        <p class="text-[12.5px] text-ink/40">{{ $albumImages->count() }} {{ Str::plural('photo', $albumImages->count()) }}</p>
                    </div>

                    <div class="mt-7 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($albumImages as $image)
                            <button type="button" data-lightbox="{{ media_url($image->image) }}" data-caption="{{ $image->title }}{{ $image->caption ? ' — '.$image->caption : '' }}" class="group relative block overflow-hidden rounded-2xl text-left focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-brand-600">
                                <img src="{{ media_url($image->image) }}" alt="{{ $image->title }}" class="aspect-[4/3] w-full object-cover transition duration-700 group-hover:scale-[1.04]" loading="lazy">
                                <span class="absolute inset-0 bg-gradient-to-t from-brand-950/85 via-brand-950/10 to-transparent opacity-90"></span>
                                <span class="absolute inset-x-0 bottom-0 p-5">
                                    <span class="block text-[14px] font-semibold leading-snug text-white">{{ $image->title }}</span>
                                    <span class="mt-1 line-clamp-2 block text-[12.5px] leading-relaxed text-white/55">{{ $image->caption }}</span>
                                </span>
                                <span class="absolute right-4 top-4 inline-flex h-8 w-8 items-center justify-center rounded-full bg-white/10 text-white opacity-0 backdrop-blur transition group-hover:opacity-100">
                                    <x-icon name="search" class="h-4 w-4" />
                                </span>
                            </button>
                        @endforeach
                    </div>
                </div>
            @empty
                <div class="rounded-2xl border border-dashed border-line py-20 text-center">
                    <x-icon name="image" class="mx-auto h-10 w-10 text-ink/20" />
                    <p class="mt-4 font-display text-lg font-semibold text-brand-950">No photos yet</p>
                </div>
            @endforelse
        </div>
    </section>
@endsection
