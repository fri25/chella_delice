<x-layouts.app title="À propos" description="Les Délices De Chella, pâtisserie artisanale à Akassato : gâteaux d’événement, viennoiseries, snacks, petits fours et traiteur.">
    <div class="mx-auto max-w-2xl">
        <x-page-title title="À propos des Délices De Chella" />

        {{-- TEXTE PROVISOIRE : à remplacer par le texte de présentation fourni par la cliente. --}}
        <div class="space-y-4 text-lg leading-relaxed">
            <p>Installée au Carrefour Gouhoue, à Adjagbo (Akassato), notre pâtisserie prépare chaque jour des douceurs faites maison.</p>
            <p>Gâteaux d’anniversaire, de mariage, de baptême, de communion ou de baby shower : chaque création est pensée avec vous, selon votre thème, vos couleurs et vos envies.</p>
            <p>Nous préparons aussi viennoiseries, snacks, petits fours et mignardises, et accompagnons vos événements avec notre service traiteur.</p>
        </div>

        <div class="mt-8 flex flex-wrap gap-2">
            <x-button :href="route('catalog.index')">Découvrir le catalogue</x-button>
            <x-button variant="secondary" :href="route('gallery')">Voir nos réalisations</x-button>
        </div>
    </div>
</x-layouts.app>
