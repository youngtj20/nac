@props([
    'name',
    'label',
    'current' => null,
    'hint' => null,
    'accept' => 'image/jpeg,image/png,image/webp',
    'wide' => true,
])

<div class="{{ $wide ? 'sm:col-span-2' : '' }}">
    <label class="admin-label">{{ $label }}</label>
    <div class="flex items-center gap-4 rounded-lg border border-slate-300 bg-white p-3">
        @if ($current)
            <img src="{{ media_url($current) }}" alt="" class="h-14 w-14 shrink-0 rounded-lg object-cover ring-1 ring-slate-200">
        @else
            <span class="inline-flex h-14 w-14 shrink-0 items-center justify-center rounded-lg bg-slate-100 text-slate-400">
                <x-icon name="image" class="h-5 w-5" />
            </span>
        @endif
        <div class="min-w-0 flex-1">
            <input
                id="{{ $name }}"
                name="{{ $name }}"
                type="file"
                accept="{{ $accept }}"
                data-file-preview
                {{ $attributes->merge(['class' => 'block w-full text-[12px] text-slate-500 file:mr-3 file:rounded-md file:border-0 file:bg-brand-50 file:px-3 file:py-2 file:text-[11.5px] file:font-semibold file:text-brand-700 hover:file:bg-brand-100']) }}
            >
            <p data-file-label="{{ $name }}" class="mt-1 truncate text-[11px] text-slate-400">
                {{ $current ? 'Leave empty to keep the current file' : 'No file selected' }}
            </p>
        </div>
    </div>
    @error($name)
        <p class="mt-1 text-[11.5px] font-medium text-red-600">{{ $message }}</p>
    @enderror
    @if ($hint)
        <p class="mt-1 text-[11px] text-slate-400">{{ $hint }}</p>
    @endif
</div>
