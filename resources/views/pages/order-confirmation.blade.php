@php($pending = $order->status === \App\Enums\OrderStatus::PendingPayment)
<x-layouts.app :title="'Commande '.$order->number" noindex>
    <div class="mx-auto max-w-2xl">
        @if ($pending)
            <x-page-title title="Paiement non finalisé" subtitle="Votre commande est enregistrée, mais l’acompte n’a pas encore été reçu." />
            <x-alert class="mb-4">
                Sans paiement, la commande sera annulée automatiquement après {{ app(\App\Services\Settings\Settings::class)->get('unpaid_expiry_hours') }} h.
                En cas de souci avec Mobile Money, écrivez-nous sur WhatsApp.
            </x-alert>
            <x-button :href="route('payments.start', $order)" size="lg" class="w-full md:w-auto">
                Payer <x-price :amount="$order->deposit_amount" /> par Mobile Money
            </x-button>
        @else
            <div class="pt-8 text-center">
                <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-emerald-100 text-emerald-700">
                    <x-ui.icon name="check" class="h-8 w-8" />
                </span>
                <h1 class="mt-4 font-display text-3xl">Merci {{ \Illuminate\Support\Str::before($order->customer_name, ' ') }} !</h1>
                <p class="mt-2 text-cocoa/70">Votre commande a bien été reçue. Nous vous la confirmons très vite sur WhatsApp.</p>
                <p class="mt-4 inline-block rounded-xl bg-white px-4 py-2 shadow-sm">
                    Numéro de commande : <strong class="tracking-wide text-brand-700">{{ $order->number }}</strong>
                </p>
            </div>
        @endif

        <div class="my-6 grid gap-2 sm:grid-cols-2">
            <x-button variant="whatsapp" :href="$whatsappUrl" target="_blank" rel="noopener">
                <x-ui.icon name="whatsapp" class="h-5 w-5" /> Envoyer le récapitulatif sur WhatsApp
            </x-button>
            <x-button variant="secondary" :href="$trackingUrl">Suivre ma commande</x-button>
        </div>
        <p class="-mt-3 mb-6 text-center text-xs text-cocoa/60">Gardez le lien de suivi : il vous permet de voir l’avancement à tout moment.</p>

        @unless ($pending)
            <div class="mb-6 rounded-2xl bg-white p-4 shadow-sm"><x-order-timeline :order="$order" /></div>
        @endunless

        @include('pages.partials.order-summary', ['order' => $order])
    </div>
</x-layouts.app>
