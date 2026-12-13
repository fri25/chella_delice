@props(['product'])
@php($image = $product->images->first())
<a href="{{ route('products.show', $product) }}" class="group flex flex-col overflow-hidden rounded-3xl bg-sand p-2.5 transition hover:-translate-y-0.5 hover:shadow-lg hover:shadow-brand-800/10">
    <div class="relative aspect-square overflow-hidden rounded-2xl bg-brand-50">
        @if ($image)
            <img src="{{ \App\Services\Media\ImageOptimizer::url($image->path, thumb: true) }}" alt="{{ $image->alt ?? $product->name }}"
                 loading="lazy" decoding="async" class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
        @else
            <div class="flex h-full items-center justify-center text-brand-200"><x-ui.icon name="gift" class="h-12 w-12" /></div>
        @endif
        @if ($product->availability === \App\Enums\ProductAvailability::Available)
            <span class="absolute left-2 top-2 rounded-full bg-white/90 px-2 py-0.5 text-[11px] font-semibold text-emerald-700">Disponible</span>
        @endif
    </div>
    <div class="flex flex-1 flex-col px-1.5 pb-1 pt-3">
        <p class="line-clamp-2 font-display text-base font-bold leading-tight md:text-lg">{{ $product->name }}</p>
        <div class="mt-auto flex flex-wrap items-center justify-between gap-2 pt-2">
            <x-price :amount="$product->base_price" :from="$product->is_customizable" class="text-sm font-semibold text-brand-700" />
            <span class="hidden rounded-full bg-sun px-3 py-1 text-xs font-semibold text-cocoa transition group-hover:bg-sun-soft sm:inline-block">Voir</span>
        </div>
    </div>
</a>
