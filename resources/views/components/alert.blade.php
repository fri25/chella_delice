@props(['type' => 'info'])
@php
    $classes = match ($type) {
        'error' => 'border-red-200 bg-red-50 text-red-800',
        'success' => 'border-emerald-200 bg-emerald-50 text-emerald-800',
        default => 'border-brand-100 bg-brand-50 text-brand-800',
    };
@endphp
<div {{ $attributes->merge(['class' => "rounded-xl border p-3.5 text-sm {$classes}"]) }} role="{{ $type === 'error' ? 'alert' : 'status' }}">
    {{ $slot }}
</div>
