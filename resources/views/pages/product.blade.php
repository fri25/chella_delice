@php
    use App\Enums\OptionSelection;

    $cover = $product->images->first();
    $lead = $product->min_lead_hours;
    $leadLabel = $lead >= 48 ? intdiv($lead, 24).' jours' : ($lead ? $lead.' h' : null);
@endphp
<x-layouts.app :title="$product->seo_title ?? $product->name"
               :description="$product->seo_description ?? $product->short_description"
               :image="$cover ? Storage::url($cover->path) : null">
    <x-slot:head>
        <script type="application/ld+json">{!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'Product',
            'name' => $product->name,
            'description' => $product->short_description,
            'image' => $product->images->map(fn ($i) => Storage::url($i->path))->all(),
            'offers' => ['@type' => 'Offer', 'priceCurrency' => 'XOF', 'price' => $product->variants->min('price') ?? $product->base_price, 'availability' => 'https://schema.org/InStock'],
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
    </x-slot:head>

    <nav class="pt-4 text-xs text-cocoa/60" aria-label="Fil d’Ariane">
        <a href="{{ route('catalog.index') }}" class="hover:text-brand-700">Catalogue</a>
        <span aria-hidden="true">›</span>
        <a href="{{ route('catalog.category', $product->category) }}" class="hover:text-brand-700">{{ $product->category->name }}</a>
    </nav>

    <div class="mt-3 grid gap-6 md:grid-cols-2 md:gap-10">
        {{-- Galerie photos --}}
        <div x-data="{ i: 0, n: {{ max(1, $product->images->count()) }} }" class="md:sticky md:top-24 md:self-start">
            <div class="no-scrollbar -mx-4 flex snap-x snap-mandatory overflow-x-auto md:mx-0 md:rounded-3xl" x-ref="track"
                 @scroll.debounce.50ms="i = Math.round($refs.track.scrollLeft / $refs.track.clientWidth)">
                @forelse ($product->images as $image)
                    <img src="{{ Storage::url($image->path) }}" alt="{{ $image->alt ?? $product->name }}"
                         class="aspect-square w-full shrink-0 snap-center object-cover"
                         @if (! $loop->first) loading="lazy" @else fetchpriority="high" @endif>
                @empty
                    <div class="flex aspect-square w-full items-center justify-center bg-brand-50 text-brand-200"><x-ui.icon name="gift" class="h-16 w-16" /></div>
                @endforelse
            </div>
            @if ($product->images->count() > 1)
                <div class="mt-2 flex justify-center gap-1.5">
                    @foreach ($product->images as $image)
                        <span class="h-1.5 rounded-full transition-all" :class="i === {{ $loop->index }} ? 'w-5 bg-brand-600' : 'w-1.5 bg-cocoa/20'"></span>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Personnalisation + ajout au panier --}}
        <form method="POST" action="{{ route('cart.store') }}" enctype="multipart/form-data"
              x-data="productCustomizer(@js($pricing))" class="space-y-5">
            @csrf
            <input type="hidden" name="product_id" value="{{ $product->id }}">

            <div>
                <h1 class="font-display text-3xl leading-tight">{{ $product->name }}</h1>
                <div class="mt-2 flex flex-wrap gap-2 text-xs font-medium">
                    <span @class(['rounded-full px-2.5 py-1', 'bg-emerald-50 text-emerald-700' => $product->availability === \App\Enums\ProductAvailability::Available, 'bg-brand-50 text-brand-700' => $product->availability !== \App\Enums\ProductAvailability::Available])>{{ $product->availability->label() }}</span>
                    @if ($leadLabel)
                        <span class="flex items-center gap-1 rounded-full bg-cocoa/5 px-2.5 py-1"><x-ui.icon name="clock" class="h-3.5 w-3.5" />À commander {{ $leadLabel }} à l’avance</span>
                    @endif
                </div>
                @if ($product->description || $product->short_description)
                    <p class="mt-3 whitespace-pre-line text-cocoa/80">{{ $product->description ?? $product->short_description }}</p>
                @endif
            </div>

            @if ($errors->any())
                <x-alert type="error">
                    @foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach
                </x-alert>
            @endif

            @if ($product->variants->isNotEmpty())
                <fieldset>
                    <legend class="mb-2 font-semibold">Taille / nombre de parts</legend>
                    <div class="grid grid-cols-2 gap-2">
                        @foreach ($product->variants as $variant)
                            <label class="cursor-pointer rounded-xl border-2 bg-white p-3 transition"
                                   :class="variantId == '{{ $variant->id }}' ? 'border-brand-500 bg-brand-50' : 'border-cocoa/10'">
                                <input type="radio" name="variant_id" value="{{ $variant->id }}" x-model="variantId" class="sr-only" required>
                                <span class="block font-medium">{{ $variant->label }}</span>
                                <x-price :amount="$variant->price" class="text-sm text-cocoa/70" />
                            </label>
                        @endforeach
                    </div>
                </fieldset>
            @endif

            @foreach ($product->optionGroups as $group)
                <fieldset>
                    <legend class="mb-2 font-semibold">{{ $group->name }}@if ($group->is_required)<span class="text-brand-600"> *</span>@endif</legend>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($group->options as $option)
                            @if ($group->selection === OptionSelection::Single)
                                <label class="cursor-pointer rounded-full border-2 px-3.5 py-2 text-sm transition"
                                       :class="single[{{ $group->id }}] == '{{ $option->id }}' ? 'border-brand-500 bg-brand-50 text-brand-800' : 'border-cocoa/10 bg-white'">
                                    <input type="radio" name="options[{{ $group->id }}]" value="{{ $option->id }}" x-model="single[{{ $group->id }}]" class="sr-only" @required($group->is_required)>
                                    {{ $option->label }}@if ($option->price_delta) <span class="text-cocoa/60">+{{ number_format($option->price_delta, 0, ',', ' ') }} F</span>@endif
                                </label>
                            @else
                                <label class="cursor-pointer rounded-full border-2 px-3.5 py-2 text-sm transition"
                                       :class="multiple.includes('{{ $option->id }}') ? 'border-brand-500 bg-brand-50 text-brand-800' : 'border-cocoa/10 bg-white'">
                                    <input type="checkbox" name="options[]" value="{{ $option->id }}" x-model="multiple" class="sr-only">
                                    {{ $option->label }}@if ($option->price_delta) <span class="text-cocoa/60">+{{ number_format($option->price_delta, 0, ',', ' ') }} F</span>@endif
                                </label>
                            @endif
                        @endforeach
                    </div>
                </fieldset>
            @endforeach

            @if ($product->is_customizable)
                <div class="space-y-3 rounded-2xl bg-white p-4 shadow-sm">
                    <p class="font-semibold">Personnalisation</p>
                    <x-field name="message" label="Texte à écrire sur le gâteau" maxlength="120" placeholder="Joyeux anniversaire Ama !" />
                    <x-field name="theme" label="Thème et couleurs souhaités" type="textarea" maxlength="500" placeholder="Ex. : Reine des neiges, bleu et blanc" />
                    @if ($product->allows_inspiration_photo)
                        <div x-data="{ name: '' }">
                            <span class="text-sm font-medium">Photo d’inspiration (facultatif)</span>
                            <label class="mt-1 flex cursor-pointer items-center gap-3 rounded-xl border-2 border-dashed border-cocoa/15 p-3 text-sm hover:border-brand-300">
                                <x-ui.icon name="upload" class="h-6 w-6 text-brand-600" />
                                <span x-text="name || 'Ajouter un modèle vu ailleurs'"></span>
                                <input type="file" name="inspiration_photo" accept="image/*" class="sr-only" @change="name = $event.target.files[0]?.name ?? ''">
                            </label>
                        </div>
                    @endif
                </div>
            @endif

            {{-- Barre d'achat : collée en bas de l'écran sur mobile --}}
            <div class="sticky bottom-0 z-20 -mx-4 flex items-center gap-3 border-t border-brand-100 bg-cream/95 px-4 py-3 backdrop-blur md:static md:mx-0 md:border-0 md:bg-transparent md:p-0">
                <div class="flex items-center rounded-full border border-cocoa/15 bg-white">
                    <button type="button" class="h-11 w-10 text-lg" @click="quantity = Math.max(1, quantity - 1)" aria-label="Diminuer">−</button>
                    <input type="number" name="quantity" min="1" max="100" x-model.number="quantity" class="w-8 bg-transparent text-center font-semibold [appearance:textfield]" aria-label="Quantité">
                    <button type="button" class="h-11 w-10 text-lg" @click="quantity = Math.min(100, quantity + 1)" aria-label="Augmenter">+</button>
                </div>
                <x-button size="lg" class="flex-1">
                    Ajouter · <span x-text="format(total)">{{ number_format($product->variants->first()?->price ?? $product->base_price, 0, ',', ' ') }} FCFA</span>
                </x-button>
            </div>

            <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener" class="flex items-center justify-center gap-2 text-sm text-cocoa/70 hover:text-brand-700">
                <x-ui.icon name="whatsapp" class="h-4 w-4" /> Une question sur ce produit ? Écrivez-nous
            </a>
        </form>
    </div>

    @if ($related->isNotEmpty())
        <section class="mt-12">
            <h2 class="mb-3 font-display text-2xl">Vous aimerez aussi</h2>
            <div class="grid grid-cols-2 gap-3 md:grid-cols-4">
                @foreach ($related as $item)
                    <x-product-card :product="$item" />
                @endforeach
            </div>
        </section>
    @endif
</x-layouts.app>
