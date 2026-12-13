<x-layouts.app>
    <x-slot:head>
        <script type="application/ld+json">{!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'Bakery',
            'name' => config('shop.name'),
            'url' => route('home'),
            'telephone' => config('shop.contact.phone'),
            'address' => ['@type' => 'PostalAddress', 'streetAddress' => 'Carrefour Gouhoue, Adjagbo', 'addressLocality' => 'Akassato', 'addressRegion' => 'Atlantique', 'addressCountry' => 'BJ'],
            'priceRange' => 'FCFA',
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
    </x-slot:head>

    @php
        $offer = $offers->first();
        $featuredImages = $featured->map(fn ($product) => $product->images->first()?->path)->filter()->values();
        $heroImage = $offer?->image
            ? Storage::url($offer->image)
            : \App\Services\Media\ImageOptimizer::url($featuredImages->first());
        $cateringImage = \App\Services\Media\ImageOptimizer::url($featuredImages->get(1) ?? $featuredImages->first());
    @endphp

    {{-- Bannière / offre du moment : fond soleil pleine largeur --}}
    <section class="relative mx-[calc(50%-50vw)] bg-linear-to-br from-sun-soft via-sun to-brand-300">
        <x-ui.leaf class="absolute -left-4 top-6 hidden h-24 w-24 -rotate-12 md:block" />
        <x-ui.leaf class="absolute right-2 top-4 h-12 w-12 rotate-[200deg] md:right-10 md:h-16 md:w-16" />

        <div class="relative mx-auto grid max-w-6xl items-center gap-8 px-4 pb-14 pt-10 md:grid-cols-[1.1fr_1fr] md:pb-24 md:pt-16">
            <div class="max-w-xl">
                @if ($offer)
                    <p class="text-xs font-semibold uppercase tracking-[.22em] text-brand-800">Offre du moment</p>
                    <h1 class="mt-3 font-display text-4xl font-bold leading-[1.05] text-cocoa md:text-6xl">{{ $offer->title }}</h1>
                    @if ($offer->subtitle)<p class="mt-4 text-lg text-cocoa/80">{{ $offer->subtitle }}</p>@endif
                    <div class="mt-7 flex flex-wrap items-center gap-4">
                        <x-button :href="$offer->link ?: route('catalog.index')" size="lg">Découvrir</x-button>
                        <a href="{{ route('catalog.index') }}" class="text-sm font-semibold text-cocoa/80 underline-offset-4 hover:underline">Tout le catalogue</a>
                    </div>
                @else
                    <p class="text-xs font-semibold uppercase tracking-[.22em] text-brand-800">Pâtisserie à Akassato</p>
                    <h1 class="mt-3 font-display text-4xl font-bold leading-[1.05] text-cocoa md:text-6xl">Des gâteaux qui font la fête</h1>
                    <p class="mt-4 text-lg text-cocoa/80">Anniversaire, mariage, baptême… Choisissez, personnalisez et commandez en quelques minutes.</p>
                    <div class="mt-7 flex flex-wrap items-center gap-4">
                        <x-button :href="route('catalog.index')" size="lg">Voir le catalogue</x-button>
                        <a href="{{ route('gallery') }}" class="text-sm font-semibold text-cocoa/80 underline-offset-4 hover:underline">Nos réalisations →</a>
                    </div>
                @endif
            </div>

            <div class="relative mx-auto w-full max-w-xs sm:max-w-sm md:max-w-md">
                    <div class="aspect-square overflow-hidden rounded-full border-[10px] border-white bg-white shadow-2xl shadow-brand-800/30">
                        @if ($heroImage)
                            <img src="{{ $heroImage }}" alt="" fetchpriority="high" class="h-full w-full object-cover">
                        @else
                            <div class="flex h-full items-center justify-center bg-linear-to-b from-brand-50 to-sun-soft"><x-ui.cake-illustration class="h-4/5 w-4/5" /></div>
                        @endif
                    </div>
                    <x-ui.leaf class="absolute -left-3 bottom-6 h-14 w-14 rotate-[100deg] md:h-20 md:w-20" />
                    <x-ui.leaf class="absolute -right-2 top-4 h-12 w-12 -rotate-45" />
                    <span class="absolute -bottom-2 right-6 rounded-full bg-white px-4 py-2 text-sm font-semibold shadow-lg">Fait maison ✦</span>
            </div>
        </div>

        <x-ui.torn-edge class="absolute inset-x-0 -bottom-px text-cream" />
    </section>

    {{-- Par occasion + promesse --}}
    <section class="grid gap-6 py-10 md:grid-cols-[1.4fr_1fr] md:items-center md:py-14">
        <div class="min-w-0">
            <h2 class="font-display text-2xl font-bold md:text-3xl">Pour quelle occasion ?</h2>
            <div class="no-scrollbar -mx-4 mt-4 flex gap-2 overflow-x-auto px-4 md:mx-0 md:flex-wrap md:px-0">
                @foreach ($events as $event)
                    <a href="{{ route('catalog.event', $event) }}" class="shrink-0 rounded-2xl bg-white px-4 py-3 text-sm font-semibold shadow-sm ring-1 ring-brand-100 transition hover:-translate-y-0.5 hover:ring-brand-300">{{ $event->name }}</a>
                @endforeach
            </div>
        </div>
        <div class="flex items-start gap-4 rounded-3xl bg-white p-5 shadow-sm">
            <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-full bg-sun-soft text-brand-700"><x-ui.icon name="gift" class="h-7 w-7" /></span>
            <div>
                <p class="font-display text-lg font-bold">Préparé avec amour</p>
                <p class="mt-1 text-sm text-cocoa/70">Chaque création est réalisée à la commande, à Akassato, avec des ingrédients choisis.</p>
                <a href="{{ route('pages.prices') }}" class="mt-2 inline-block text-sm font-semibold text-brand-700 hover:underline">Voir notre grille tarifaire →</a>
            </div>
        </div>
    </section>

    {{-- Produits phares --}}
    @if ($featured->isNotEmpty())
        <section class="mb-14">
            <div class="mb-5 flex items-end justify-between gap-4">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[.2em] text-brand-600">Sélection</p>
                    <h2 class="font-display text-2xl font-bold md:text-3xl">Nos coups de cœur</h2>
                </div>
                <a href="{{ route('catalog.index') }}" class="shrink-0 text-sm font-semibold text-brand-700 hover:underline">Tout voir →</a>
            </div>
            <div class="grid grid-cols-2 gap-3 md:grid-cols-4 md:gap-5">
                @foreach ($featured as $product)
                    <x-product-card :product="$product" />
                @endforeach
            </div>
        </section>
    @endif

    {{-- Comment commander --}}
    <section class="mb-14">
        <h2 class="font-display text-2xl font-bold md:text-3xl">Commander, c’est simple</h2>
        <ol class="mt-6 grid gap-6 sm:grid-cols-2 md:grid-cols-4 md:gap-0 md:divide-x md:divide-dashed md:divide-brand-200">
            @foreach ([
                ['gift', 'Je choisis', 'Un gâteau, des viennoiseries ou des petits fours dans le catalogue.'],
                ['star', 'Je personnalise', 'Taille, parfum, texte, thème… et même une photo d’inspiration.'],
                ['truck', 'Je commande', 'Je choisis la date et le retrait à Akassato ou la livraison.'],
                ['phone', 'Je paie l’acompte', 'Par MTN MoMo ou Moov Money pour les créations sur mesure.'],
            ] as $i => [$icon, $step, $text])
                <li class="flex gap-4 md:flex-col md:px-6 md:first:pl-0 md:last:pr-0">
                    <span class="relative flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-sun-soft text-brand-700">
                        <x-ui.icon :name="$icon" class="h-6 w-6" />
                        <span class="absolute -right-1.5 -top-1.5 flex h-6 w-6 items-center justify-center rounded-full bg-brand-600 text-xs font-bold text-white">{{ $i + 1 }}</span>
                    </span>
                    <span>
                        <span class="font-display text-lg font-bold">{{ $step }}</span><br>
                        <span class="text-sm text-cocoa/70">{{ $text }}</span>
                    </span>
                </li>
            @endforeach
        </ol>
    </section>

    {{-- Bande sable : la carte + traiteur --}}
    <section class="relative mx-[calc(50%-50vw)] mb-14 bg-sand">
        <x-ui.torn-edge flip class="absolute inset-x-0 -top-px text-cream" />
        <div class="mx-auto grid max-w-6xl gap-5 px-4 py-14 md:grid-cols-[1fr_1.6fr] md:py-20">
            <div class="rounded-3xl bg-cream p-5 md:p-6">
                <h2 class="font-display text-2xl font-bold">Toute la carte</h2>
                <ul class="mt-4 divide-y divide-brand-100">
                    @foreach ($categories as $category)
                        <li>
                            <a href="{{ route('catalog.category', $category) }}" class="group flex items-center gap-3 py-2.5">
                                <span class="h-12 w-12 shrink-0 overflow-hidden rounded-xl bg-brand-100">
                                    @if ($category->image)
                                        <img src="{{ \App\Services\Media\ImageOptimizer::url($category->image, thumb: true) }}" alt="" loading="lazy" class="h-full w-full object-cover">
                                    @endif
                                </span>
                                <span class="flex-1 font-semibold group-hover:text-brand-700">{{ $category->name }}</span>
                                <x-ui.icon name="chevron-right" class="h-4 w-4 text-cocoa/40 transition group-hover:translate-x-0.5 group-hover:text-brand-600" />
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="relative flex flex-col justify-between overflow-hidden rounded-3xl bg-white p-6 md:flex-row md:items-center md:p-10">
                <div class="relative z-10 max-w-sm">
                    <p class="text-xs font-semibold uppercase tracking-[.2em] text-brand-600">Traiteur & événements</p>
                    <h2 class="mt-2 font-display text-3xl font-bold uppercase leading-tight md:text-4xl">Un événement, une grande quantité ?</h2>
                    <p class="mt-3 text-cocoa/70">Petits fours, buffets et traiteur pour entreprises, églises et associations.</p>
                    <x-button :href="route('quotes.create')" class="mt-6">Demander un devis</x-button>
                </div>
                <div class="relative mt-8 aspect-square w-48 shrink-0 self-center md:mt-0 md:w-64">
                    @if ($cateringImage)
                        <img src="{{ $cateringImage }}" alt="" loading="lazy" class="h-full w-full rounded-full border-8 border-white object-cover shadow-xl">
                    @else
                        <div class="flex h-full w-full items-center justify-center rounded-full border-8 border-white bg-sun-soft shadow-xl"><x-ui.cake-illustration class="h-4/5 w-4/5" /></div>
                    @endif
                    <x-ui.leaf class="absolute -left-4 -top-2 h-14 w-14 -rotate-12" />
                </div>
            </div>
        </div>
        <x-ui.torn-edge class="absolute inset-x-0 -bottom-px text-cream" />
    </section>

    {{-- Avis --}}
    @if ($reviews->isNotEmpty())
        <section>
            <div class="mb-6 text-center">
                <p class="text-xs font-semibold uppercase tracking-[.2em] text-brand-600">Avis clients</p>
                <h2 class="font-display text-2xl font-bold md:text-3xl">Ils nous ont fait confiance</h2>
            </div>
            <div class="no-scrollbar -mx-4 flex snap-x gap-4 overflow-x-auto px-4 md:mx-0 md:grid md:grid-cols-3 md:px-0">
                @foreach ($reviews as $review)
                    <blockquote class="w-72 shrink-0 snap-start rounded-3xl bg-white p-5 shadow-sm md:w-auto">
                        @if ($review->photo)
                            <img src="{{ \App\Services\Media\ImageOptimizer::url($review->photo, thumb: true) }}" alt="Retour de {{ $review->customer_name }}" loading="lazy" decoding="async" class="mb-3 h-44 w-full rounded-2xl bg-sand object-cover object-top">
                        @endif
                        @if ($review->rating)
                            <span class="flex text-brand-500" aria-label="{{ $review->rating }} sur 5">@for ($i = 1; $i <= 5; $i++)<x-ui.icon name="star" @class(['h-4 w-4', 'opacity-25' => $i > $review->rating]) />@endfor</span>
                        @endif
                        @if ($review->comment)
                            <p class="mt-3 text-sm">{{ \Illuminate\Support\Str::limit($review->comment, 160) }}</p>
                        @endif
                        <footer class="mt-3 text-xs font-semibold text-cocoa/70">{{ $review->customer_name }}@if ($review->source) <span class="font-normal text-cocoa/50">· via {{ $review->source }}</span>@endif</footer>
                    </blockquote>
                @endforeach
            </div>
            <p class="mt-6 text-center"><a href="{{ route('reviews.index') }}" class="text-sm font-semibold text-brand-700 hover:underline">Tous les avis →</a></p>
        </section>
    @endif
</x-layouts.app>
