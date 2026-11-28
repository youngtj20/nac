@props([
    'eyebrow' => null,
    'title',
    'subtitle' => null,
    'image' => null,
    'breadcrumbs' => [],
    'meta' => null,
])

<section class="relative overflow-hidden border-b border-line bg-mint-50">
    <div class="absolute inset-0 bg-contour opacity-80" aria-hidden="true"></div>
    <div class="absolute -left-20 bottom-0 h-64 w-64 rounded-full bg-mint-200/70 blur-3xl" aria-hidden="true"></div>

    <div class="container-x relative py-11 sm:py-14 lg:py-16">
        <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-[11px] text-ink/45">
            <a href="{{ route('home') }}" class="transition hover:text-brand-800">Home</a>
            @foreach ($breadcrumbs as $label => $url)
                <x-icon name="chevron-right" class="h-3 w-3 text-ink/25" />
                @if ($url)
                    <a href="{{ $url }}" class="transition hover:text-brand-800">{{ $label }}</a>
                @else
                    <span class="text-ink/70">{{ $label }}</span>
                @endif
            @endforeach
        </nav>

        <div class="mt-7 grid items-center gap-9 lg:grid-cols-12 lg:gap-12">
            <div class="{{ $image ? 'lg:col-span-7' : 'lg:col-span-9' }}">
                @if ($eyebrow)
                    <span class="eyebrow-pill">{{ $eyebrow }}</span>
                @endif
                <h1 class="display-2 mt-4 text-ink">{{ $title }}</h1>
                @if ($subtitle)
                    <p class="mt-4 max-w-2xl text-[1.0625rem] leading-relaxed text-muted">{{ $subtitle }}</p>
                @endif
                @if ($meta)
                    <div class="mt-6 flex flex-wrap items-center gap-x-6 gap-y-3 text-[12px] text-ink/50">
                        @foreach ($meta as $item)
                            <span class="inline-flex items-center gap-2">
                                @if (is_array($item))
                                    <x-icon :name="$item['icon'] ?? 'info'" class="h-3.5 w-3.5 text-brand-600" />
                                    @if (! empty($item['url']))
                                        <a href="{{ $item['url'] }}" class="transition hover:text-brand-800">{{ $item['text'] }}</a>
                                    @else
                                        {{ $item['text'] }}
                                    @endif
                                @else
                                    {{ $item }}
                                @endif
                            </span>
                        @endforeach
                    </div>
                @endif
            </div>

            @if ($image)
                <div class="lg:col-span-5">
                    <div class="overflow-hidden rounded-2xl shadow-soft">
                        <img src="{{ $image }}" alt="" class="aspect-[16/10] w-full object-cover" loading="eager">
                    </div>
                </div>
            @endif
        </div>
    </div>
</section>
