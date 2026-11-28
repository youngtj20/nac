@props([
    'eyebrow' => null,
    'title',
    'description' => null,
    'link' => null,
    'linkLabel' => 'View all',
    'dark' => false,
    'center' => false,
])

<div class="{{ $center ? 'mx-auto max-w-2xl text-center' : 'flex flex-col gap-6 md:flex-row md:items-end md:justify-between' }}">
    <div class="{{ $center ? '' : 'max-w-2xl' }}">
        @if ($eyebrow)
            <span class="eyebrow-pill {{ $dark ? '!bg-white/10 !text-mint-300' : '' }}">{{ $eyebrow }}</span>
        @endif
        <h2 class="display-2 mt-4 {{ $dark ? 'text-white' : 'text-ink' }}">{{ $title }}</h2>
        @if ($description)
            <p class="mt-4 text-[1.0625rem] leading-relaxed {{ $dark ? 'text-white/55' : 'text-muted' }}">{{ $description }}</p>
        @endif
    </div>
    @if ($link)
        <a href="{{ $link }}" class="link-arrow shrink-0 {{ $dark ? '!text-mint-300 hover:!text-white' : '' }}">
            {{ $linkLabel }}
            <x-icon name="arrow-right" class="h-4 w-4" />
        </a>
    @endif
</div>
