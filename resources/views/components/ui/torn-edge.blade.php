{{-- Bord « papier déchiré » entre deux sections. La couleur suit currentColor (ex. class="text-cream"). --}}
@props(['flip' => false])
<svg {{ $attributes->merge(['class' => 'pointer-events-none block h-5 w-full md:h-8'.($flip ? ' rotate-180' : '')]) }}
     viewBox="0 0 1200 40" preserveAspectRatio="none" aria-hidden="true" focusable="false">
    <path fill="currentColor" d="M0 40V18l40 4 45-10 45 8 40-10 50 9 40-5 50 10 40-13 50 7 55-9 45 12 45-8 55 7 40-12 50 9 45-5 50 11 45-13 50 9 45-6 50 9 45-13 45 9 45-6 50 9 40-7v26Z"/>
</svg>
