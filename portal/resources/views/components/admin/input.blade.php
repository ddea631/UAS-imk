@props(['label', 'name', 'type' => 'text', 'value' => '', 'hint' => null])

@php
    $resolvedValue = old($name, $value);
@endphp

<label for="{{ $name }}" class="flex flex-col gap-gutter-xs">
    <span class="font-label text-label-md text-light-primary">{{ $label }}</span>
    <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ $resolvedValue }}" {{ $attributes->merge(['class' => 'w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2.5 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-1 focus:ring-light-primary']) }}>
    @if ($hint)
        <span class="font-body text-body-sm text-light-on-surface-variant">{{ $hint }}</span>
    @endif
    @error($name)
        <span class="font-body text-body-sm text-light-error">{{ $message }}</span>
    @enderror
</label>
