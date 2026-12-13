@php
    use App\Enums\FulfillmentType;
    use App\Enums\PaymentMode;

    $toPayNow = match ($data->paymentMode) {
        PaymentMode::DepositOnline => $quote->depositAmount,
        PaymentMode::FullOnline => $quote->total,
        PaymentMode::OnPickup => 0,
    };
@endphp
<x-layouts.app title="Récapitulatif" noindex :whatsapp="false">
    <x-page-title title="Vérifiez votre commande" subtitle="Tout est correct ? Validez pour envoyer votre commande à la pâtisserie." />

    <div class="grid gap-6 md:grid-cols-[1fr_20rem] md:items-start">
        <div class="space-y-4">
            <section class="rounded-2xl bg-white p-4 shadow-sm">
                <h2 class="font-display text-lg">Articles</h2>
                <ul class="mt-2 divide-y divide-brand-50">
                    @foreach ($quote->lines as $priced)
                        <li class="flex justify-between gap-3 py-3">
                            <div>
                                <p class="font-medium">{{ $priced->line->quantity }} × {{ $priced->product->name }}</p>
                                @include('pages.partials.priced-line-details', ['priced' => $priced])
                            </div>
                            <x-price :amount="$priced->total" class="shrink-0 text-sm font-semibold" />
                        </li>
                    @endforeach
                </ul>
            </section>

            <section class="grid gap-4 rounded-2xl bg-white p-4 shadow-sm md:grid-cols-2">
                <div>
                    <h2 class="font-display text-lg">{{ $data->fulfillment->label() }}</h2>
                    <p class="mt-1 flex items-center gap-2 text-sm"><x-ui.icon name="clock" class="h-4 w-4 text-brand-600" />{{ ucfirst($data->scheduledAt->translatedFormat('l j F Y à H\hi')) }}</p>
                    @if ($data->fulfillment === FulfillmentType::Delivery)
                        <p class="mt-1 flex gap-2 text-sm"><x-ui.icon name="pin" class="h-4 w-4 shrink-0 translate-y-0.5 text-brand-600" />{{ $zone?->name }} — {{ $data->deliveryAddress }}</p>
                    @else
                        <p class="mt-1 flex gap-2 text-sm"><x-ui.icon name="pin" class="h-4 w-4 shrink-0 translate-y-0.5 text-brand-600" />{{ config('shop.contact.address') }}</p>
                    @endif
                </div>
                <div>
                    <h2 class="font-display text-lg">Vos coordonnées</h2>
                    <p class="mt-1 text-sm">{{ $data->customerName }}<br>{{ $data->customerPhone }}
                        @if ($data->customerArea)<br>{{ $data->customerArea }}@endif
                        @if ($data->customerEmail)<br>{{ $data->customerEmail }}@endif
                    </p>
                    @if ($data->notes)
                        <p class="mt-2 text-sm text-cocoa/70">« {{ $data->notes }} »</p>
                    @endif
                </div>
            </section>
        </div>

        <aside class="rounded-2xl bg-white p-4 shadow-sm md:sticky md:top-24">
            <dl class="space-y-1 text-sm">
                <div class="flex justify-between"><dt>Sous-total</dt><dd><x-price :amount="$quote->subtotal" /></dd></div>
                @if ($quote->discount)
                    <div class="flex justify-between text-emerald-700"><dt>Code {{ $quote->promoCode }}</dt><dd>− <x-price :amount="$quote->discount" /></dd></div>
                @endif
                @if ($data->fulfillment === FulfillmentType::Delivery)
                    <div class="flex justify-between"><dt>Livraison</dt><dd><x-price :amount="$quote->deliveryFee" /></dd></div>
                @endif
                <div class="flex justify-between border-t border-brand-100 pt-2 text-base font-bold"><dt>Total</dt><dd><x-price :amount="$quote->total" /></dd></div>
            </dl>

            @if ($data->promoCode && ! $quote->promoCode)
                <x-alert type="error" class="mt-3">Le code « {{ $data->promoCode }} » n’est pas valable pour cette commande.</x-alert>
            @endif

            <div class="mt-3 rounded-xl bg-brand-50 p-3 text-sm">
                <p class="font-semibold">{{ $data->paymentMode->label() }}</p>
                @if ($toPayNow)
                    <p class="mt-1">À payer maintenant : <x-price :amount="$toPayNow" class="font-bold text-brand-700" /></p>
                    @if ($toPayNow < $quote->total)
                        <p class="text-cocoa/70">Reste à régler le jour J : <x-price :amount="$quote->total - $toPayNow" /></p>
                    @endif
                @else
                    <p class="mt-1 text-cocoa/70">Vous réglez la totalité le jour J.</p>
                @endif
            </div>

            <form method="POST" action="{{ route('checkout.store') }}" class="mt-4" x-data="{ sending: false }" @submit="sending = true">
                @csrf
                <x-honeypot />
                @foreach ($input as $name => $value)
                    @if (filled($value))
                        <input type="hidden" name="{{ $name }}" value="{{ $value }}">
                    @endif
                @endforeach
                <x-button size="lg" class="w-full" ::disabled="sending">
                    <span x-show="!sending">{{ $toPayNow ? 'Valider et payer' : 'Valider ma commande' }}</span>
                    <span x-show="sending" x-cloak>Envoi…</span>
                </x-button>
            </form>
            <a href="{{ route('checkout.create') }}" class="mt-3 block text-center text-sm text-brand-700 hover:underline">Modifier</a>
        </aside>
    </div>
</x-layouts.app>
