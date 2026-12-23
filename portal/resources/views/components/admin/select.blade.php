@props(['label', 'name', 'options' => [], 'value' => '', 'placeholder' => null, 'hint' => null])

@php
    $selected = (string) old($name, $value);
@endphp

<label for="{{ $name }}" class="flex flex-col gap-gutter-xs">
    <span class="font-label text-label-md text-light-primary">{{ $label }}</span>
    <select id="{{ $name }}" name="{{ $name }}" {{ $attributes->merge(['class' => 'w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary']) }}>
        @if ($placeholder !== null)
            <option value="">{{ $placeholder }}</option>
        @endif
        @foreach ($options as $optionValue => $optionLabel)
            <option value="{{ $optionValue }}" @selected($selected === (string) $optionValue)>{{ $optionLabel }}</option>
        @endforeach
    </select>
    @if ($hint)
        <span class="font-body text-body-sm text-light-on-surface-variant">{{ $hint }}</span>
    @endif
    @error($name)
        <span class="font-body text-body-sm text-light-error">{{ $message }}</span>
    @enderror
</label>
