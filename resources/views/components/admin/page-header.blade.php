@props(['title' => null, 'subtitle' => null, 'back' => null])

<div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
    <div>
        @if ($back)
            <a href="{{ $back }}" class="mb-2 inline-flex items-center gap-1.5 text-[12px] font-medium text-slate-500 transition hover:text-brand-700">
                <x-icon name="arrow-left" class="h-3.5 w-3.5" />
                Back
            </a>
        @endif
        <h1 class="font-display text-[1.55rem] font-semibold tracking-[-0.02em] text-slate-900">{{ $title }}</h1>
        @if ($subtitle)
            <p class="mt-1.5 text-[13px] text-slate-500">{{ $subtitle }}</p>
        @endif
    </div>
    @if (! $slot->isEmpty())
        <div class="flex flex-wrap items-center gap-2.5">{{ $slot }}</div>
    @endif
</div>
