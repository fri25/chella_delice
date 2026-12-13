<x-layouts.app title="Commander" noindex :whatsapp="false">
    <x-page-title title="Finaliser ma commande" subtitle="Plus que quelques informations : aucune création de compte n’est nécessaire." />

    @error('checkout')
        <x-alert type="error" class="mb-4">{{ $message }}</x-alert>
    @enderror

    <form method="POST" action="{{ route('checkout.review') }}" class="grid gap-6 md:grid-cols-[1fr_20rem] md:items-start"
          x-data="checkoutForm(@js([
              'subtotal' => $quote->subtotal,
              'depositRate' => $quote->depositRate,
              'zones' => $zones->pluck('fee', 'id'),
              'earliest' => $earliest->format('Y-m-d\TH:i'),
              'unavailable' => $unavailable,
              'fulfillment' => old('fulfillment', 'pickup'),
              'zoneId' => old('delivery_zone_id'),
              'date' => old('scheduled_date'),
              'time' => old('scheduled_time'),
              'paymentMode' => old('payment_mode', $allowsPayOnPickup ? 'on_pickup' : 'deposit_online'),
          ]))">
        @csrf
        <x-honeypot />

        <div class="space-y-6">
            {{-- 1. Récupération --}}
            <fieldset class="rounded-2xl bg-white p-4 shadow-sm">
                <legend class="sr-only">Mode de récupération</legend>
                <h2 class="mb-3 font-display text-xl">1. Retrait ou livraison</h2>
                <div class="grid grid-cols-2 gap-2">
                    <label class="flex cursor-pointer flex-col items-center gap-1 rounded-xl border-2 p-3 text-center text-sm transition"
                           :class="fulfillment === 'pickup' ? 'border-brand-500 bg-brand-50' : 'border-cocoa/10'">
                        <input type="radio" name="fulfillment" value="pickup" x-model="fulfillment" class="sr-only">
                        <x-ui.icon name="store" class="h-6 w-6 text-brand-600" />
                        <span class="font-semibold">Retrait</span>
                        <span class="text-xs text-cocoa/60">À la boutique, Akassato</span>
                    </label>
                    <label class="flex cursor-pointer flex-col items-center gap-1 rounded-xl border-2 p-3 text-center text-sm transition"
                           :class="fulfillment === 'delivery' ? 'border-brand-500 bg-brand-50' : 'border-cocoa/10'">
                        <input type="radio" name="fulfillment" value="delivery" x-model="fulfillment" class="sr-only">
                        <x-ui.icon name="truck" class="h-6 w-6 text-brand-600" />
                        <span class="font-semibold">Livraison</span>
                        <span class="text-xs text-cocoa/60">Frais selon la zone</span>
                    </label>
                </div>
                @error('fulfillment')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror

                <div x-show="fulfillment === 'delivery'" x-collapse class="mt-4 space-y-3" x-cloak>
                    <x-field name="delivery_zone_id" label="Zone de livraison" type="select" x-model="zoneId" ::required="fulfillment === 'delivery'">
                        <option value="">Choisir…</option>
                        @foreach ($zones as $zone)
                            <option value="{{ $zone->id }}">{{ $zone->name }} — {{ number_format($zone->fee, 0, ',', ' ') }} FCFA</option>
                        @endforeach
                    </x-field>
                    <x-field name="delivery_address" label="Adresse ou repère" placeholder="Ex. : Von après la pharmacie, maison bleue" ::required="fulfillment === 'delivery'" />
                </div>
            </fieldset>

            {{-- 2. Date --}}
            <fieldset class="rounded-2xl bg-white p-4 shadow-sm">
                <legend class="sr-only">Date et heure</legend>
                <h2 class="mb-1 font-display text-xl">2. Pour quand ?</h2>
                <p class="mb-3 text-sm text-cocoa/70">
                    Au plus tôt le <strong>{{ $earliest->translatedFormat('l j F') }}</strong>@if ($quote->maxLeadHours) (délai de préparation)@endif.
                </p>
                <div class="grid grid-cols-2 gap-3">
                    <x-field name="scheduled_date" label="Date" type="date" required x-model="date"
                             min="{{ $earliest->toDateString() }}" max="{{ now()->addDays(120)->toDateString() }}" />
                    <x-field name="scheduled_time" label="Heure" type="select" required x-model="time">
                        <option value="">Choisir…</option>
                        @foreach ($timeSlots as $slot)
                            <option value="{{ $slot }}" :disabled="isSlotTooEarly('{{ $slot }}')">{{ str_replace(':', 'h', $slot) }}</option>
                        @endforeach
                    </x-field>
                </div>
                <p class="mt-2 text-sm text-red-600" x-show="dateUnavailable" x-cloak>
                    Désolée, nous ne pouvons pas honorer de commande ce jour-là. Merci de choisir une autre date.
                </p>
            </fieldset>

            {{-- 3. Coordonnées --}}
            <fieldset class="rounded-2xl bg-white p-4 shadow-sm">
                <legend class="sr-only">Vos coordonnées</legend>
                <h2 class="mb-3 font-display text-xl">3. Vos coordonnées</h2>
                <div class="grid gap-3 md:grid-cols-2">
                    <x-field name="customer_name" label="Nom et prénom" required autocomplete="name" />
                    <x-field name="customer_phone" label="Téléphone WhatsApp" type="tel" required autocomplete="tel" inputmode="tel"
                             placeholder="01 XX XX XX XX" hint="Nous vous confirmerons la commande sur ce numéro." />
                    <x-field name="customer_area" label="Quartier" autocomplete="address-level3" />
                    <x-field name="customer_email" label="E-mail (facultatif)" type="email" autocomplete="email" hint="Pour recevoir le récapitulatif par e-mail." />
                    <x-field name="notes" label="Remarques (facultatif)" type="textarea" class="md:col-span-2" maxlength="1000" />
                </div>
            </fieldset>

            {{-- 4. Paiement --}}
            <fieldset class="rounded-2xl bg-white p-4 shadow-sm">
                <legend class="sr-only">Paiement</legend>
                <h2 class="mb-3 font-display text-xl">4. Paiement</h2>
                <div class="space-y-2">
                    @if ($allowsPayOnPickup)
                        <label class="flex cursor-pointer gap-3 rounded-xl border-2 p-3 transition" :class="paymentMode === 'on_pickup' ? 'border-brand-500 bg-brand-50' : 'border-cocoa/10'">
                            <input type="radio" name="payment_mode" value="on_pickup" x-model="paymentMode" class="mt-1 accent-brand-600">
                            <span><span class="font-semibold">Payer au retrait ou à la livraison</span><br><span class="text-sm text-cocoa/70">En espèces ou Mobile Money, le jour J.</span></span>
                        </label>
                    @endif
                    <label class="flex cursor-pointer gap-3 rounded-xl border-2 p-3 transition" :class="paymentMode === 'deposit_online' ? 'border-brand-500 bg-brand-50' : 'border-cocoa/10'">
                        <input type="radio" name="payment_mode" value="deposit_online" x-model="paymentMode" class="mt-1 accent-brand-600">
                        <span>
                            <span class="font-semibold">Acompte de {{ $quote->depositRate }} % par Mobile Money</span>
                            <span class="font-semibold text-brand-700" x-text="'— ' + format(deposit)"></span><br>
                            <span class="text-sm text-cocoa/70">MTN MoMo ou Moov Money. Le solde est réglé au retrait ou à la livraison.</span>
                        </span>
                    </label>
                    <label class="flex cursor-pointer gap-3 rounded-xl border-2 p-3 transition" :class="paymentMode === 'full_online' ? 'border-brand-500 bg-brand-50' : 'border-cocoa/10'">
                        <input type="radio" name="payment_mode" value="full_online" x-model="paymentMode" class="mt-1 accent-brand-600">
                        <span><span class="font-semibold">Tout payer maintenant par Mobile Money</span><br><span class="text-sm text-cocoa/70">MTN MoMo ou Moov Money.</span></span>
                    </label>
                </div>
                @error('payment_mode')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror

                <x-field name="promo_code" label="Code promo (facultatif)" class="mt-4" autocapitalize="characters" />
            </fieldset>
        </div>

        {{-- Résumé --}}
        <aside class="rounded-2xl bg-white p-4 shadow-sm md:sticky md:top-24">
            <h2 class="font-display text-lg">Votre commande</h2>
            <ul class="mt-2 divide-y divide-brand-50 text-sm">
                @foreach ($quote->lines as $priced)
                    <li class="flex justify-between gap-2 py-2">
                        <span>{{ $priced->line->quantity }} × {{ $priced->product->name }}@if ($priced->variant) <span class="text-cocoa/60">({{ $priced->variant->label }})</span>@endif</span>
                        <x-price :amount="$priced->total" class="shrink-0" />
                    </li>
                @endforeach
            </ul>
            <dl class="mt-2 space-y-1 border-t border-brand-100 pt-2 text-sm">
                <div class="flex justify-between"><dt>Sous-total</dt><dd><x-price :amount="$quote->subtotal" /></dd></div>
                <div class="flex justify-between"><dt>Livraison</dt><dd x-text="fulfillment === 'delivery' ? (zoneId ? format(deliveryFee) : '—') : 'Gratuit'"></dd></div>
                <div class="flex justify-between text-base font-bold"><dt>Total</dt><dd x-text="format(total)"></dd></div>
            </dl>
            <x-button size="lg" class="mt-4 w-full" ::disabled="dateUnavailable">Vérifier ma commande</x-button>
            <p class="mt-2 text-center text-xs text-cocoa/60">Rien n’est encore payé : vous verrez un récapitulatif.</p>
        </aside>
    </form>
</x-layouts.app>
