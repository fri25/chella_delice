<x-layouts.app title="Mon panier" noindex>
    <x-page-title title="Mon panier" />

    @if ($quote->isEmpty())
        <div class="rounded-2xl bg-white p-8 text-center shadow-sm">
            <x-ui.icon name="cart" class="mx-auto h-10 w-10 text-brand-300" />
            <p class="mt-3 font-medium">Votre panier est vide.</p>
            <p class="mt-1 text-sm text-cocoa/70">Laissez-vous tenter par nos gâteaux, viennoiseries et petits fours.</p>
            <x-button :href="route('catalog.index')" class="mt-5">Voir le catalogue</x-button>
        </div>
    @else
        <div class="grid gap-6 md:grid-cols-[1fr_20rem] md:items-start">
            <ul class="space-y-3">
                @foreach ($quote->lines as $priced)
                    @php($image = $priced->product->images->first())
                    <li class="flex gap-3 rounded-2xl bg-white p-3 shadow-sm">
                        <a href="{{ route('products.show', $priced->product) }}" class="h-20 w-20 shrink-0 overflow-hidden rounded-xl bg-brand-50">
                            @if ($image)
                                <img src="{{ \App\Services\Media\ImageOptimizer::url($image->path, thumb: true) }}" alt="" class="h-full w-full object-cover" loading="lazy">
                            @endif
                        </a>

                        <div class="min-w-0 flex-1">
                            <div class="flex items-start justify-between gap-2">
                                <a href="{{ route('products.show', $priced->product) }}" class="font-medium leading-tight">{{ $priced->product->name }}</a>
                                <form method="POST" action="{{ route('cart.destroy', $priced->line->id) }}">
                                    @csrf @method('DELETE')
                                    <button class="-m-1 rounded-full p-1 text-cocoa/50 hover:text-red-600" aria-label="Retirer {{ $priced->product->name }}">
                                        <x-ui.icon name="trash" class="h-5 w-5" />
                                    </button>
                                </form>
                            </div>

                            @include('pages.partials.priced-line-details', ['priced' => $priced])

                            <div class="mt-2 flex items-center justify-between">
                                <form method="POST" action="{{ route('cart.update', $priced->line->id) }}" class="flex items-center rounded-full border border-cocoa/15">
                                    @csrf @method('PATCH')
                                    <button name="quantity" value="{{ $priced->line->quantity - 1 }}" class="h-9 w-9 text-lg" aria-label="Diminuer la quantité">−</button>
                                    <span class="w-8 text-center text-sm font-semibold" aria-live="polite">{{ $priced->line->quantity }}</span>
                                    <button name="quantity" value="{{ $priced->line->quantity + 1 }}" class="h-9 w-9 text-lg" aria-label="Augmenter la quantité">+</button>
                                </form>
                                <x-price :amount="$priced->total" class="font-semibold" />
                            </div>
                        </div>
                    </li>
                @endforeach
            </ul>

            <aside class="rounded-2xl bg-white p-4 shadow-sm md:sticky md:top-24">
                <dl class="space-y-1 text-sm">
                    <div class="flex justify-between"><dt>Sous-total ({{ $quote->itemCount() }} article{{ $quote->itemCount() > 1 ? 's' : '' }})</dt><dd><x-price :amount="$quote->subtotal" /></dd></div>
                    <div class="flex justify-between text-cocoa/60"><dt>Livraison</dt><dd>calculée à l’étape suivante</dd></div>
                </dl>
                @if ($quote->hasCustomItems)
                    <p class="mt-3 rounded-xl bg-brand-50 p-3 text-xs text-brand-800">
                        Votre panier contient une création sur mesure : un acompte de {{ $quote->depositRate }} % par Mobile Money sera demandé pour confirmer la commande.
                    </p>
                @endif
                <x-button :href="route('checkout.create')" size="lg" class="mt-4 w-full">Commander</x-button>
                <a href="{{ route('catalog.index') }}" class="mt-3 block text-center text-sm text-brand-700 underline-offset-2 hover:underline">Continuer mes achats</a>
            </aside>
        </div>
    @endif
</x-layouts.app>
