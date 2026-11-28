@props(['publication'])

<a href="{{ route('publications.download', $publication) }}" class="group flex min-w-0 items-center gap-4 rounded-xl border border-line bg-white p-4 transition-all hover:border-brand-200 hover:shadow-soft">
    <span class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-lg bg-brand-50 text-brand-700 transition-colors group-hover:bg-brand-700 group-hover:text-white">
        <x-icon name="document" class="h-5 w-5" />
    </span>
    <span class="min-w-0 flex-1">
        <span class="block truncate text-[15px] font-semibold text-brand-950 group-hover:text-brand-800">{{ $publication->title }}</span>
        <span class="mt-1 flex flex-wrap items-center gap-x-2.5 gap-y-1 text-[12px] text-ink/45">
            <span class="font-medium uppercase tracking-[0.08em] text-brand-600">{{ $publication->category }}</span>
            <span class="h-1 w-1 rounded-full bg-mint-400"></span>
            <span>{{ $publication->published_at?->format('M Y') }}</span>
            <span class="h-1 w-1 rounded-full bg-mint-400"></span>
            <span>{{ format_bytes($publication->file_size) }}</span>
        </span>
    </span>
    <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-full border border-line text-ink/40 transition-colors group-hover:border-brand-600 group-hover:bg-brand-700 group-hover:text-white">
        <x-icon name="download" class="h-4 w-4" />
    </span>
</a>
