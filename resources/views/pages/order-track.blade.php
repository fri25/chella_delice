<x-layouts.app :title="'Suivi de la commande '.$order->number" noindex>
    <div class="mx-auto max-w-2xl">
        <x-page-title :title="'Commande '.$order->number" :subtitle="'Passée le '.$order->created_at->translatedFormat('j F Y').' par '.$order->customer_name" />

        <div class="mb-6 rounded-2xl bg-white p-4 shadow-sm">
            <x-order-timeline :order="$order" />

            @if ($last = $order->statusHistory->first())
                <p class="mt-4 text-center text-xs text-cocoa/60">
                    Dernière mise à jour : {{ $last->created_at->translatedFormat('j F à H\hi') }}
                    @if ($last->note) — {{ $last->note }}@endif
                </p>
            @endif
        </div>

        @include('pages.partials.order-summary', ['order' => $order])

        <p class="mt-6 text-center text-sm">
            Une question ? <a href="{{ app(\App\Services\WhatsApp\WhatsAppLink::class)->to("Bonjour, j'ai une question sur ma commande {$order->number}.") }}" class="font-semibold text-brand-700 hover:underline" target="_blank" rel="noopener">Écrivez-nous sur WhatsApp</a>
        </p>
    </div>
</x-layouts.app>
