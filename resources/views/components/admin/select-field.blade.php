@props([
    'name',
    'label',
    'options' => [],
    'selected' => null,
    'placeholder' => null,
    'required' => false,
    'hint' => null,
    'wide' => false,
])

<div class="{{ $wide ? 'sm:col-span-2' : '' }}">
    <label for="{{ $name }}" class="admin-label">
        {{ $label }}
        @if ($required)<span class="text-red-500">*</span>@endif
    </label>
    <select id="{{ $name }}" name="{{ $name }}" @if($required) required @endif {{ $attributes->merge(['class' => 'admin-input']) }}>
        @if ($placeholder !== null)
            <option value="">{{ $placeholder }}</option>
        @endif
        @foreach ($options as $optionValue => $optionLabel)
            <option value="{{ $optionValue }}" @selected((string) old($name, $selected) === (string) $optionValue)>{{ $optionLabel }}</option>
        @endforeach
    </select>
    @error($name)
        <p class="mt-1 text-[11.5px] font-medium text-red-600">{{ $message }}</p>
    @enderror
    @if ($hint)
        <p class="mt-1 text-[11px] text-slate-400">{{ $hint }}</p>
    @endif
</div>
