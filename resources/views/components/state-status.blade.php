@props(['state'])

<span class="inline-flex items-center gap-2 rounded-full border border-line bg-white px-2.5 py-1 text-[10px] font-semibold text-ink/65">
    <span class="h-2 w-2 rounded-full" style="background: {{ $state->status_color }}"></span>
    {{ $state->implementation_status }}
</span>
