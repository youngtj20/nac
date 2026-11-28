@props(['name', 'label', 'checked' => false, 'description' => null])

<label for="{{ $name }}" class="flex cursor-pointer items-start gap-3 rounded-lg border border-slate-200 bg-slate-50/60 px-4 py-3">
    <input type="hidden" name="{{ $name }}" value="0">
    <input
        id="{{ $name }}"
        name="{{ $name }}"
        type="checkbox"
        value="1"
        @checked(old($name, $checked))
        class="mt-0.5 h-4 w-4 rounded border-slate-300 text-brand-700 focus:ring-brand-500"
    >
    <span>
        <span class="block text-[12.5px] font-semibold text-slate-800">{{ $label }}</span>
        @if ($description)
            <span class="mt-0.5 block text-[11px] leading-relaxed text-slate-500">{{ $description }}</span>
        @endif
    </span>
</label>
@error($name)
    <p class="mt-1 text-[11.5px] font-medium text-red-600">{{ $message }}</p>
@enderror
