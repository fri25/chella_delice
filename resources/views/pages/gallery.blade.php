<x-layouts.app title="Nos réalisations" description="Gâteaux d’anniversaire, de mariage, de baptême et de baby shower réalisés par Les Délices De Chella à Akassato. Inspirez-vous pour votre prochain événement.">
    <x-page-title title="Nos réalisations" subtitle="Quelques gâteaux déjà livrés. Un modèle vous plaît ? Commandez-le ou envoyez-nous votre inspiration." />

    <nav class="no-scrollbar -mx-4 mb-5 flex gap-2 overflow-x-auto px-4" aria-label="Filtrer par occasion">
        <a href="{{ route('gallery') }}" @class(['shrink-0 rounded-full px-4 py-2 text-sm', 'bg-brand-600 text-white' => ! request('occasion'), 'bg-white shadow-sm' => request('occasion')])>Toutes</a>
        @foreach ($events as $event)
            <a href="{{ route('gallery', ['occasion' => $event->slug]) }}" @class(['shrink-0 rounded-full px-4 py-2 text-sm', 'bg-brand-600 text-white' => request('occasion') === $event->slug, 'bg-white shadow-sm' => request('occasion') !== $event->slug])>{{ $event->name }}</a>
        @endforeach
    </nav>

    @if ($items->isEmpty())
        <p class="rounded-2xl bg-white p-8 text-center text-cocoa/70 shadow-sm">Les photos arrivent bientôt !</p>
    @else
        <div class="columns-2 gap-3 md:columns-4" x-data="{ open: null }">
            @foreach ($items as $item)
                <button type="button" class="mb-3 block w-full overflow-hidden rounded-xl bg-brand-50 break-inside-avoid" @click="open = @js(['src' => Storage::url($item->image), 'title' => $item->title])">
                    <img src="{{ \App\Services\Media\ImageOptimizer::url($item->image, thumb: true) }}" alt="{{ $item->title ?? 'Réalisation '.($item->event?->name ?? '') }}" loading="lazy" decoding="async" class="w-full">
                </button>
            @endforeach

            {{-- Visionneuse --}}
            <div x-show="open" x-cloak x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center bg-black/85 p-4" @click="open = null" @keydown.escape.window="open = null" role="dialog" aria-modal="true">
                <figure class="max-h-full" @click.stop>
                    <img :src="open?.src" :alt="open?.title ?? ''" class="max-h-[80vh] rounded-xl">
                    <figcaption class="mt-2 text-center text-white" x-text="open?.title"></figcaption>
                </figure>
                <button type="button" class="absolute right-4 top-4 rounded-full bg-white/10 p-2 text-white" aria-label="Fermer"><x-ui.icon name="close" class="h-6 w-6" /></button>
            </div>
        </div>
        <div class="mt-6">{{ $items->links() }}</div>
    @endif

    <div class="mt-10 rounded-2xl bg-brand-600 p-6 text-center text-white">
        <p class="font-display text-2xl">Envie d’un modèle unique ?</p>
        <p class="mt-1 opacity-90">Choisissez un gâteau et joignez votre photo d’inspiration.</p>
        <x-button variant="secondary" :href="route('catalog.category', 'gateaux-devenement')" class="mt-4">Créer mon gâteau</x-button>
    </div>
</x-layouts.app>
