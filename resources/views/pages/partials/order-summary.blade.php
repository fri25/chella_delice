{{-- Résumé d'une commande enregistrée (instantanés OrderItem). --}}
<section class="rounded-2xl bg-white p-4 shadow-sm">
    <ul class="divide-y divide-brand-50">
        @foreach ($order->items as $item)
            <li class="flex justify-between gap-3 py-3">
                <div>
                    <p class="font-medium">{{ $item->quantity }} × {{ $item->product_name }}</p>
                    <ul class="mt-0.5 space-y-0.5 text-xs text-cocoa/70">
                        @if ($item->variant_label)<li>{{ $item->variant_label }}</li>@endif
                        @foreach ($item->customization['options'] ?? [] as $option)
                            <li>{{ $option['group'] }} : {{ $option['label'] }}</li>
                        @endforeach
                        @if (! empty($item->customization['message']))<li>Texte : « {{ $item->customization['message'] }} »</li>@endif
                        @if (! empty($item->customization['theme']))<li>Thème : {{ $item->customization['theme'] }}</li>@endif
                    </ul>
                </div>
                <x-price :amount="$item->line_total" class="shrink-0 text-sm font-semibold" />
            </li>
        @endforeach
    </ul>

    <dl class="mt-2 space-y-1 border-t border-brand-100 pt-3 text-sm">
        <div class="flex justify-between"><dt>Sous-total</dt><dd><x-price :amount="$order->subtotal" /></dd></div>
        @if ($order->discount)
            <div class="flex justify-between text-emerald-700"><dt>Réduction</dt><dd>− <x-price :amount="$order->discount" /></dd></div>
        @endif
        @if ($order->delivery_fee)
            <div class="flex justify-between"><dt>Livraison</dt><dd><x-price :amount="$order->delivery_fee" /></dd></div>
        @endif
        <div class="flex justify-between text-base font-bold"><dt>Total</dt><dd><x-price :amount="$order->total" /></dd></div>
        @if ($order->amount_paid)
            <div class="flex justify-between text-emerald-700"><dt>Déjà payé</dt><dd><x-price :amount="$order->amount_paid" /></dd></div>
            <div class="flex justify-between font-semibold"><dt>Reste à payer le jour J</dt><dd><x-price :amount="$order->balanceDue()" /></dd></div>
        @endif
    </dl>
</section>

<section class="mt-4 rounded-2xl bg-white p-4 text-sm shadow-sm">
    <p class="flex items-center gap-2 font-semibold"><x-ui.icon name="{{ $order->fulfillment === \App\Enums\FulfillmentType::Delivery ? 'truck' : 'store' }}" class="h-5 w-5 text-brand-600" />{{ $order->fulfillment->label() }}</p>
    <p class="mt-1">{{ ucfirst($order->scheduled_at->translatedFormat('l j F Y à H\hi')) }}</p>
    <p class="mt-1 text-cocoa/70">
        @if ($order->fulfillment === \App\Enums\FulfillmentType::Delivery)
            {{ $order->deliveryZone?->name }} — {{ $order->delivery_address }}
        @else
            {{ config('shop.contact.address') }}
        @endif
    </p>
</section>
