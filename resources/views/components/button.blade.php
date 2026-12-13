@props(['variant' => 'primary', 'href' => null, 'size' => 'md'])
@php
    $classes = 'inline-flex items-center justify-center gap-2 rounded-full font-semibold transition active:scale-[.98] disabled:opacity-60 '
        .match ($size) { 'sm' => 'px-4 py-2 text-sm', 'lg' => 'px-6 py-3.5 text-base', default => 'px-5 py-3 text-sm' }.' '
        .match ($variant) {
            'secondary' => 'border border-brand-200 bg-white text-brand-700 hover:bg-brand-50',
            'sun' => 'bg-sun text-cocoa shadow-sm hover:bg-sun-soft',
            'ghost' => 'text-brand-700 hover:bg-brand-50',
            'whatsapp' => 'bg-[#25D366] text-white hover:bg-[#1fb857]',
            default => 'bg-brand-600 text-white shadow-sm hover:bg-brand-700',
        };
@endphp
@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</a>
@else
    <button {{ $attributes->merge(['type' => 'submit', 'class' => $classes]) }}>{{ $slot }}</button>
@endif
