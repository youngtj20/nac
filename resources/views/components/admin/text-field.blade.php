@props([
    'name',
    'label',
    'value' => null,
    'type' => 'text',
    'required' => false,
    'placeholder' => '',
    'hint' => null,
    'wide' => false,
])

<div class="{{ $wide ? 'sm:col-span-2' : '' }}">
    <label for="{{ $name }}" class="admin-label">
        {{ $label }}
        @if ($required)<span class="text-red-500">*</span>@endif
    </label>
    <input
        id="{{ $name }}"
        name="{{ $name }}"
        type="{{ $type }}"
        value="{{ old($name, $value) }}"
        placeholder="{{ $placeholder }}"
        @if ($required) required @endif
        {{ $attributes->merge(['class' => 'admin-input']) }}
    >
    @error($name)
        <p class="mt-1 text-[11.5px] font-medium text-red-600">{{ $message }}</p>
    @enderror
    @if ($hint)
        <p class="mt-1 text-[11px] text-slate-400">{{ $hint }}</p>
    @endif
</div>
