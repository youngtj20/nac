@props(['label', 'value', 'icon' => 'dashboard', 'meta' => null, 'href' => null, 'accent' => 'brand'])

@php
    $tag = $href ? 'a' : 'div';
@endphp

<{{ $tag }} @if($href) href="{{ $href }}" @endif class="group admin-card flex items-start justify-between p-5 transition-all {{ $href ? 'hover:-translate-y-0.5 hover:shadow-md' : '' }}">
    <div>
        <p class="text-[11px] font-semibold uppercase tracking-[0.08em] text-slate-500">{{ $label }}</p>
        <p class="mt-2 font-display text-[1.7rem] font-semibold leading-none text-slate-900">{{ $value }}</p>
        @if ($meta)
            <p class="mt-2 text-[11.5px] text-slate-400">{{ $meta }}</p>
        @endif
    </div>
    <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg {{ $accent === 'mint' ? 'bg-mint-100 text-brand-800' : 'bg-brand-50 text-brand-700' }} transition-colors group-hover:bg-brand-800 group-hover:text-white">
        <x-icon :name="$icon" class="h-5 w-5" />
    </span>
</{{ $tag }}>
