@php
    $cartCount = app(\App\Services\Cart\CartService::class)->count();
    $links = [
        ['catalog.index', 'Catalogue'],
        ['pages.prices', 'Tarifs'],
        ['gallery', 'Nos réalisations'],
        ['quotes.create', 'Traiteur & devis'],
        ['reviews.index', 'Avis'],
        ['orders.lookup', 'Suivre ma commande'],
        ['pages.contact', 'Contact'],
    ];
@endphp
<header class="sticky top-0 z-30 bg-white/95 shadow-[0_1px_0_rgb(47_33_24/0.06)] backdrop-blur" x-data="{ open: false }" @keydown.escape="open = false">
    <div class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-4 py-3">
        <a href="{{ route('home') }}" class="flex items-center gap-2 leading-none">
            {{-- Remplacer par le logo dès réception --}}
            <span class="flex h-10 w-10 items-center justify-center rounded-full bg-sun font-display text-xl font-bold text-brand-800">C</span>
            <span class="flex flex-col">
                <span class="font-display text-lg font-bold text-cocoa">Les Délices</span>
                <span class="text-[10px] font-semibold uppercase tracking-[.22em] text-brand-600">de Chella</span>
            </span>
        </a>

        <nav class="hidden xl:block" aria-label="Navigation principale">
            <ul class="flex gap-6 text-sm font-medium">
                @foreach ($links as [$route, $label])
                    <li>
                        <a href="{{ route($route) }}" @class([
                            'relative py-1 transition hover:text-brand-600',
                            'text-brand-600 after:absolute after:inset-x-0 after:-bottom-0.5 after:h-0.5 after:rounded-full after:bg-sun' => request()->routeIs($route),
                        ])>{{ $label }}</a>
                    </li>
                @endforeach
            </ul>
        </nav>

        <div class="flex items-center gap-1">
            <a href="{{ route('catalog.index') }}#recherche" class="hidden rounded-full p-2.5 hover:bg-brand-50 sm:block" aria-label="Rechercher dans le catalogue">
                <x-ui.icon name="search" class="h-5 w-5" />
            </a>
            <a href="{{ route('cart.show') }}" class="relative rounded-full p-2.5 hover:bg-brand-50" aria-label="Panier ({{ $cartCount }} article{{ $cartCount > 1 ? 's' : '' }})">
                <x-ui.icon name="cart" class="h-6 w-6" />
                @if ($cartCount)
                    <span class="absolute right-0.5 top-0.5 flex h-5 min-w-5 items-center justify-center rounded-full bg-brand-600 px-1 text-[11px] font-bold text-white">{{ $cartCount }}</span>
                @endif
            </a>
            <x-button :href="route('catalog.index')" size="sm" class="ml-1 hidden sm:inline-flex">Commander</x-button>
            <button type="button" class="rounded-full p-2.5 hover:bg-brand-50 xl:hidden" @click="open = !open" :aria-expanded="open" aria-controls="menu-mobile" aria-label="Menu">
                <x-ui.icon name="menu" class="h-6 w-6" x-show="!open" />
                <x-ui.icon name="close" class="h-6 w-6" x-show="open" x-cloak />
            </button>
        </div>
    </div>

    <nav id="menu-mobile" class="border-t border-brand-100 bg-white xl:hidden" x-show="open" x-collapse x-cloak aria-label="Navigation mobile">
        <ul class="px-4 py-2">
            @foreach ($links as [$route, $label])
                <li><a href="{{ route($route) }}" class="flex items-center justify-between border-b border-brand-50 py-3.5 font-medium last:border-0">{{ $label }} <x-ui.icon name="chevron-right" class="h-4 w-4 text-cocoa/40" /></a></li>
            @endforeach
            <li class="py-3 sm:hidden"><x-button :href="route('catalog.index')" class="w-full">Commander</x-button></li>
        </ul>
    </nav>
</header>
