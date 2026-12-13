@props([
    'name',
    'label',
    'type' => 'text',
    'value' => null,
    'hint' => null,
    'required' => false,
])
@php
    $id = 'f-'.str_replace(['[', ']', '.'], '-', $name);
    $errorKey = str_replace(['[', ']'], ['.', ''], $name);
    $hasError = $errors->has($errorKey);
    $inputClass = 'mt-1 block w-full rounded-xl border bg-white px-3.5 py-3 text-base outline-none transition focus:border-brand-500 focus:ring-2 focus:ring-brand-100 '
        .($hasError ? 'border-red-400' : 'border-cocoa/15');
@endphp
<div {{ $attributes->only('class') }}>
    <label for="{{ $id }}" class="text-sm font-medium">
        {{ $label }}@if ($required)<span class="text-brand-600"> *</span>@endif
    </label>

    @if ($type === 'textarea')
        <textarea id="{{ $id }}" name="{{ $name }}" rows="3" @required($required)
                  {{ $attributes->except('class')->merge(['class' => $inputClass]) }}>{{ old($errorKey, $value) }}</textarea>
    @elseif ($type === 'select')
        <select id="{{ $id }}" name="{{ $name }}" @required($required)
                {{ $attributes->except('class')->merge(['class' => $inputClass]) }}>
            {{ $slot }}
        </select>
    @else
        <input id="{{ $id }}" type="{{ $type }}" name="{{ $name }}" value="{{ old($errorKey, $value) }}" @required($required)
               {{ $attributes->except('class')->merge(['class' => $inputClass]) }}>
    @endif

    @if ($hasError)
        <p class="mt-1 text-sm text-red-600">{{ $errors->first($errorKey) }}</p>
    @elseif ($hint)
        <p class="mt-1 text-xs text-cocoa/60">{{ $hint }}</p>
    @endif
</div>
