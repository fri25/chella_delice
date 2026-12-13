@php
    $heading = $currentCategory?->name ?? ($currentEvent ? 'Gâteaux de '.mb_strtolower($currentEvent->name) : 'Catalogue');
    $description = $currentCategory?->description ?? $currentEvent?->description
        ?? ($currentEvent ? "Gâteaux de {$currentEvent->name} personnalisés à Akassato et Abomey-Calavi. Commande en ligne, retrait ou livraison." : null);
    $activeFilters = array_filter($filters);
    // Les liens « puces » restent sur la page courante (catégorie/occasion) en conservant les autres filtres.
    $chipUrl = fn (array $change) => route('catalog.index', array_filter([...$filters, ...$change]));
@endphp
<x-layouts.app :title="$heading" :description="$description">
    <x-page-title :title="$heading" :subtitle="$currentCategory?->description" />

    <form method="GET" action="{{ route('catalog.index') }}" class="mb-4" x-data="{ more: {{ isset($activeFilters['prix_min']) || isset($activeFilters['prix_max']) ? 'true' : 'false' }} }">
        @foreach (['categorie', 'occasion'] as $keep)
            @if (! empty($filters[$keep]))<input type="hidden" name="{{ $keep }}" value="{{ $filters[$keep] }}">@endif
        @endforeach

        <div class="flex gap-2">
            <label class="relative flex-1">
                <span class="sr-only">Rechercher</span>
                <x-ui.icon name="search" class="pointer-events-none absolute left-3.5 top-1/2 h-5 w-5 -translate-y-1/2 text-cocoa/40" />
                <input id="recherche" type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Rechercher un gâteau, un snack…"
                       class="w-full rounded-full border border-cocoa/15 bg-white py-3 pl-11 pr-4 outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-100">
            </label>
            <button type="button" class="rounded-full border border-cocoa/15 bg-white px-4 text-sm font-medium" @click="more = !more" :aria-expanded="more">Prix</button>
        </div>

        <div x-show="more" x-collapse x-cloak class="mt-2 flex items-end gap-2">
            <x-field name="prix_min" label="Prix min (FCFA)" type="number" min="0" step="500" :value="$filters['prix_min'] ?? null" class="flex-1" inputmode="numeric" />
            <x-field name="prix_max" label="Prix max (FCFA)" type="number" min="0" step="500" :value="$filters['prix_max'] ?? null" class="flex-1" inputmode="numeric" />
            <x-button>OK</x-button>
        </div>
    </form>

    <nav class="no-scrollbar -mx-4 mb-2 flex gap-2 overflow-x-auto px-4" aria-label="Catégories">
        <a href="{{ $chipUrl(['categorie' => null]) }}" @class(['shrink-0 rounded-full px-4 py-2 text-sm', 'bg-brand-600 text-white' => empty($filters['categorie']), 'bg-white shadow-sm' => ! empty($filters['categorie'])])>Tout</a>
        @foreach ($categories as $c)
            <a href="{{ $chipUrl(['categorie' => $c->slug]) }}" @class(['shrink-0 rounded-full px-4 py-2 text-sm', 'bg-brand-600 text-white' => ($filters['categorie'] ?? null) === $c->slug, 'bg-white shadow-sm' => ($filters['categorie'] ?? null) !== $c->slug])>{{ $c->name }}</a>
        @endforeach
    </nav>
    <nav class="no-scrollbar -mx-4 mb-5 flex gap-2 overflow-x-auto px-4" aria-label="Occasions">
        @foreach ($events as $e)
            @php($on = ($filters['occasion'] ?? null) === $e->slug)
            <a href="{{ $chipUrl(['occasion' => $on ? null : $e->slug]) }}" @class(['shrink-0 rounded-full border px-3 py-1.5 text-xs', 'border-brand-500 bg-brand-50 text-brand-700' => $on, 'border-cocoa/15' => ! $on])>{{ $e->name }}@if ($on) ✕@endif</a>
        @endforeach
    </nav>

    @if ($products->isEmpty())
        <div class="rounded-2xl bg-white p-8 text-center shadow-sm">
            <p class="font-medium">Aucun produit ne correspond à votre recherche.</p>
            <p class="mt-1 text-sm text-cocoa/70">Vous cherchez quelque chose de précis ? Demandez-nous sur WhatsApp, nous réalisons aussi sur mesure.</p>
            @if ($activeFilters)<x-button variant="secondary" :href="route('catalog.index')" class="mt-4">Effacer les filtres</x-button>@endif
        </div>
    @else
        <p class="mb-3 text-sm text-cocoa/60">{{ $products->total() }} produit{{ $products->total() > 1 ? 's' : '' }}</p>
        <div class="grid grid-cols-2 gap-3 md:grid-cols-4">
            @foreach ($products as $product)
                <x-product-card :product="$product" />
            @endforeach
        </div>
        <div class="mt-6">{{ $products->links() }}</div>
    @endif
</x-layouts.app>
