@props(['title', 'subtitle' => null])
<div class="pb-4 pt-6 md:pt-10">
    <h1 class="font-display text-3xl leading-tight text-cocoa md:text-4xl">{{ $title }}</h1>
    @if ($subtitle)
        <p class="mt-2 max-w-2xl text-cocoa/70">{{ $subtitle }}</p>
    @endif
    {{ $slot }}
</div>
