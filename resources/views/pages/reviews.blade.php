<x-layouts.app title="Avis clients" description="Ce que nos clients pensent des gâteaux et viennoiseries des Délices De Chella à Akassato.">
    <x-page-title title="Avis clients">
        @if ($reviews->total())
            <p class="mt-2 flex items-center gap-2">
                <span class="flex text-caramel">@for ($i = 1; $i <= 5; $i++)<x-ui.icon name="star" @class(['h-5 w-5', 'opacity-25' => $i > round($average)]) />@endfor</span>
                <span class="font-semibold">{{ number_format($average, 1, ',', ' ') }}/5</span>
                <span class="text-sm text-cocoa/60">({{ $reviews->total() }} avis)</span>
            </p>
        @endif
    </x-page-title>

    <div class="grid gap-8 md:grid-cols-[1fr_22rem] md:items-start">
        <div>
            @forelse ($reviews as $review)
                <article class="mb-3 rounded-2xl bg-white p-4 shadow-sm">
                    <div class="flex items-center justify-between gap-3">
                        <p class="font-semibold">{{ $review->customer_name }}</p>
                        @if ($review->rating)
                            <span class="flex text-brand-500" aria-label="{{ $review->rating }} sur 5">@for ($i = 1; $i <= 5; $i++)<x-ui.icon name="star" @class(['h-4 w-4', 'opacity-25' => $i > $review->rating]) />@endfor</span>
                        @endif
                    </div>
                    @if ($review->comment)<p class="mt-2 text-sm">{{ $review->comment }}</p>@endif
                    @if ($review->photo)
                        <a href="{{ \App\Services\Media\ImageOptimizer::url($review->photo) }}" target="_blank" rel="noopener" class="mt-3 block w-fit overflow-hidden rounded-xl ring-1 ring-brand-100 transition hover:ring-brand-300">
                            <img src="{{ \App\Services\Media\ImageOptimizer::url($review->photo, thumb: true) }}" alt="Retour de {{ $review->customer_name }}" loading="lazy" decoding="async" class="max-h-80 w-auto">
                            <span class="sr-only">(agrandir la photo)</span>
                        </a>
                    @endif
                    <p class="mt-2 text-xs text-cocoa/50">{{ $review->published_at?->translatedFormat('F Y') }}@if ($review->source) · via {{ $review->source }}@endif</p>
                </article>
            @empty
                <p class="rounded-2xl bg-white p-8 text-center text-cocoa/70 shadow-sm">Soyez le premier à donner votre avis !</p>
            @endforelse
            <div class="mt-4">{{ $reviews->links() }}</div>
        </div>

        <form method="POST" action="{{ route('reviews.store') }}" class="space-y-3 rounded-2xl bg-white p-4 shadow-sm md:sticky md:top-24" x-data="{ rating: {{ (int) old('rating', 5) }} }">
            @csrf
            <x-honeypot />
            <h2 class="font-display text-xl">Donnez votre avis</h2>
            <fieldset>
                <legend class="text-sm font-medium">Votre note <span class="text-brand-600">*</span></legend>
                <div class="mt-1 flex gap-1">
                    @for ($i = 1; $i <= 5; $i++)
                        <label class="cursor-pointer">
                            <input type="radio" name="rating" value="{{ $i }}" x-model.number="rating" class="sr-only">
                            <x-ui.icon name="star" class="h-8 w-8 transition" ::class="rating >= {{ $i }} ? 'text-caramel' : 'text-cocoa/15'" />
                            <span class="sr-only">{{ $i }} étoile{{ $i > 1 ? 's' : '' }}</span>
                        </label>
                    @endfor
                </div>
                @error('rating')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
            </fieldset>
            <x-field name="customer_name" label="Votre prénom" required autocomplete="given-name" />
            <x-field name="comment" label="Votre commentaire" type="textarea" maxlength="1000" />
            <x-button class="w-full">Publier mon avis</x-button>
            <p class="text-xs text-cocoa/60">Les avis sont publiés après vérification.</p>
        </form>
    </div>
</x-layouts.app>
