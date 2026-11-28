@props(['icon' => 'info', 'title', 'text' => null])

<div class="rounded-xl border border-dashed border-slate-300 bg-slate-50/50 px-6 py-14 text-center">
    <span class="mx-auto inline-flex h-11 w-11 items-center justify-center rounded-full bg-white text-slate-300 shadow-sm">
        <x-icon :name="$icon" class="h-5 w-5" />
    </span>
    <p class="mt-4 font-display text-[15px] font-semibold text-slate-700">{{ $title }}</p>
    @if ($text)
        <p class="mx-auto mt-1 max-w-sm text-[12.5px] leading-relaxed text-slate-400">{{ $text }}</p>
    @endif
    @if (! $slot->isEmpty())
        <div class="mt-5">{{ $slot }}</div>
    @endif
</div>
