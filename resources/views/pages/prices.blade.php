<x-layouts.app title="Grille tarifaire – Gâteaux, mini cakes & mini fours" description="Gâteaux d’anniversaire dès 6 000 FCFA, bento cakes, pièces montées, mini cakes et mini fours par lot : tous nos prix. Commande 24 h à l’avance.">
    {{-- En-tête soleil, dans l'esprit de la page d'accueil --}}
    <section class="relative mx-[calc(50%-50vw)] bg-linear-to-br from-sun-soft via-sun to-brand-300">
        <x-ui.leaf class="absolute -left-4 top-6 hidden h-20 w-20 -rotate-12 md:block" />
        <x-ui.leaf class="absolute right-4 top-4 h-12 w-12 rotate-[200deg] md:right-12 md:h-16 md:w-16" />
        <div class="relative mx-auto max-w-6xl px-4 pb-14 pt-10 text-center md:pb-20 md:pt-14">
            <p class="font-display text-lg italic text-brand-800">Le goût du fait maison, avec passion</p>
            <h1 class="mt-2 font-display text-4xl font-bold uppercase leading-tight text-cocoa md:text-5xl">Grille tarifaire</h1>
            @if ($sections->count() > 1)
                <nav aria-label="Rubriques de la grille" class="mt-5 flex flex-wrap justify-center gap-2">
                    @foreach ($sections as $section)
                        <a href="#{{ $section['slug'] }}" class="rounded-full bg-white/85 px-4 py-2 font-display text-base font-semibold text-brand-700 shadow-sm transition hover:bg-white md:text-lg">{{ $section['title'] }}</a>
                    @endforeach
                </nav>
            @endif
        </div>
        <x-ui.torn-edge class="absolute inset-x-0 -bottom-px text-cream" />
    </section>

    @forelse ($sections as $section)
        <section id="{{ $section['slug'] }}" class="scroll-mt-24 pt-10 md:pt-14" aria-labelledby="titre-{{ $section['slug'] }}">
            <div class="mb-5 flex flex-wrap items-center gap-x-4 gap-y-2">
                <h2 id="titre-{{ $section['slug'] }}" class="-skew-x-6 rounded-xl bg-brand-700 px-5 py-2 font-display text-2xl font-bold text-white shadow-sm md:text-3xl">
                    <span class="inline-block skew-x-6">{{ $section['title'] }}</span>
                </h2>
                <p class="rounded-full bg-sun-soft px-4 py-1.5 text-sm font-semibold italic text-brand-800">{{ $section['tagline'] }}</p>
            </div>

            @if ($section['layout'] === 'cards')
                <ul class="grid grid-cols-2 gap-3 md:grid-cols-4 md:gap-4">
                    @foreach ($section['products'] as $product)
                        @php
                            $image = $product->images->first();
                            $lot = $product->variants->first();
                        @endphp
                        <li>
                            <a href="{{ route('products.show', $product) }}" class="group flex h-full flex-col overflow-hidden rounded-3xl bg-white p-2 text-center shadow-sm ring-1 ring-brand-100 transition hover:-translate-y-0.5 hover:shadow-md hover:ring-brand-300">
                                <span class="block aspect-[4/3] overflow-hidden rounded-2xl bg-sand">
                                    @if ($image)
                                        <img src="{{ \App\Services\Media\ImageOptimizer::url($image->path, thumb: true) }}" alt="{{ $image->alt ?? $product->name }}" loading="lazy" decoding="async" class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
                                    @else
                                        <span class="flex h-full items-center justify-center text-brand-300"><x-ui.icon name="gift" class="h-8 w-8" /></span>
                                    @endif
                                </span>
                                <span class="flex flex-1 flex-col items-center px-1.5 pb-2 pt-3">
                                    <span class="font-display text-sm font-bold leading-tight md:text-base">{{ $product->name }}</span>
                                    @if ($lot)
                                        <span class="mt-0.5 text-xs text-cocoa/70">{{ $lot->label }}</span>
                                    @elseif ($product->is_customizable)
                                        <span class="mt-0.5 text-xs text-cocoa/70">à partir de</span>
                                    @endif
                                    <span class="mt-auto pt-2.5">
                                        <x-price :amount="$lot?->price ?? $product->base_price" class="inline-block rounded-full bg-brand-700 px-3.5 py-1 text-sm font-bold text-white" />
                                    </span>
                                </span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            @else
                <ul class="grid gap-3 md:grid-cols-2 md:gap-4">
                    @foreach ($section['products'] as $product)
                        @php
                            $image = $product->images->first();
                            $lot = $product->variants->first();
                        @endphp
                        <li>
                            <a href="{{ route('products.show', $product) }}" class="group flex items-center gap-4 rounded-3xl bg-white p-2.5 pr-4 shadow-sm ring-1 ring-brand-100 transition hover:-translate-y-0.5 hover:shadow-md hover:ring-brand-300">
                                <span class="h-20 w-24 shrink-0 overflow-hidden rounded-2xl bg-sand md:h-24 md:w-32">
                                    @if ($image)
                                        <img src="{{ \App\Services\Media\ImageOptimizer::url($image->path, thumb: true) }}" alt="{{ $image->alt ?? $product->name }}" loading="lazy" decoding="async" class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
                                    @else
                                        <span class="flex h-full items-center justify-center text-brand-300"><x-ui.icon name="gift" class="h-8 w-8" /></span>
                                    @endif
                                </span>
                                <span class="min-w-0 flex-1">
                                    <span class="block font-display text-base font-bold leading-tight md:text-lg">{{ $product->name }}</span>
                                    @if ($lot)
                                        <span class="mt-0.5 block text-sm text-cocoa/70">{{ $lot->label }}</span>
                                    @endif
                                    <x-price :amount="$lot?->price ?? $product->base_price" :from="! $lot && $product->is_customizable" class="mt-2 inline-block rounded-full bg-brand-700 px-3.5 py-1 text-sm font-bold text-white" />
                                </span>
                                <x-ui.icon name="chevron-right" class="h-5 w-5 shrink-0 text-cocoa/30 transition group-hover:translate-x-0.5 group-hover:text-brand-600" />
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endif

            @if ($section['slug'] === 'petits-fours-et-mignardises')
                <p class="mt-5 flex flex-col items-center gap-3 rounded-3xl bg-brand-700 px-6 py-5 text-center text-lg leading-snug text-white sm:flex-row sm:justify-center sm:text-left">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-white/15"><x-ui.icon name="gift" class="h-6 w-6" /></span>
                    <span><span class="font-display font-bold text-sun-soft">Le mélange des produits est possible</span> à partir d’une commande de <strong class="whitespace-nowrap">10 000 FCFA</strong></span>
                </p>
            @endif
        </section>
    @empty
        <p class="mt-10 rounded-3xl bg-white p-8 text-center text-cocoa/70">La grille tarifaire sera bientôt disponible. Contactez-nous pour connaître nos prix.</p>
    @endforelse

    {{-- Conditions --}}
    <section aria-label="Conditions de commande et de livraison" class="mt-12 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ([
            ['clock', 'Commande', '24 h à l’avance', null],
            ['phone', 'Contact', '+229 01 53 98 91 41', 'tel:'.config('shop.contact.phone')],
            ['truck', 'Livraison', 'À la charge du client', null],
        ] as [$icon, $label, $value, $href])
            <div class="flex items-center gap-4 rounded-3xl bg-white p-5 shadow-sm">
                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-sun-soft text-brand-700"><x-ui.icon :name="$icon" class="h-6 w-6" /></span>
                <span>
                    <span class="block text-sm text-cocoa/70">{{ $label }}</span>
                    @if ($href)
                        <a href="{{ $href }}" class="font-display text-lg font-bold hover:text-brand-700">{{ $value }}</a>
                    @else
                        <span class="block font-display text-lg font-bold">{{ $value }}</span>
                    @endif
                </span>
            </div>
        @endforeach

        <div class="flex gap-4 rounded-3xl bg-white p-5 shadow-sm sm:col-span-2 lg:col-span-2">
            <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-sun-soft text-brand-700"><x-ui.icon name="pin" class="h-6 w-6" /></span>
            <div>
                <p class="font-semibold">Nous livrons à Cotonou et environs</p>
                <p class="mt-1 text-sm text-cocoa/70">Akpakpa · Fidjrossè · Calavi · Godomey · Akassato… Pour les mini fours, à partir de <strong class="text-cocoa">20 petits fours minimum</strong>.</p>
            </div>
        </div>
        <div class="flex gap-4 rounded-3xl bg-white p-5 shadow-sm sm:col-span-2 lg:col-span-1">
            <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-sun-soft text-brand-700"><x-ui.icon name="store" class="h-6 w-6" /></span>
            <div>
                <p class="font-semibold">Buffets et grandes manifestations</p>
                <p class="mt-1 text-sm text-cocoa/70">Pour 100 · 200 · 1 000 personnes et au-delà.</p>
            </div>
        </div>
    </section>

    <div class="mt-8 flex flex-wrap justify-center gap-3">
        <x-button :href="route('catalog.index')" size="lg">Commander en ligne</x-button>
        <x-button variant="secondary" :href="route('quotes.create')" size="lg">Devis pour un buffet</x-button>
    </div>
    <p class="mt-6 text-center font-display text-lg italic text-brand-700">Votre satisfaction est notre plus belle recette !</p>
</x-layouts.app>
