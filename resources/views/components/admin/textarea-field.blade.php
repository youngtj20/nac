@props([
    'name',
    'label',
    'value' => null,
    'required' => false,
    'placeholder' => '',
    'hint' => null,
    'rows' => 5,
    'wide' => true,
])

<div class="{{ $wide ? 'sm:col-span-2' : '' }}">
    <label for="{{ $name }}" class="admin-label">
        {{ $label }}
        @if ($required)<span class="text-red-500">*</span>@endif
    </label>
    <textarea
        id="{{ $name }}"
        name="{{ $name }}"
        rows="{{ $rows }}"
        placeholder="{{ $placeholder }}"
        @if ($required) required @endif
        {{ $attributes->merge(['class' => 'admin-input resize-y']) }}
    >{{ old($name, $value) }}</textarea>
    @error($name)
        <p class="mt-1 text-[11.5px] font-medium text-red-600">{{ $message }}</p>
    @enderror
    @if ($hint)
        <p class="mt-1 text-[11px] text-slate-400">{{ $hint }}</p>
    @endif
</div>
