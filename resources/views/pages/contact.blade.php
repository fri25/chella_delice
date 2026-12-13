@php
    $settings = app(\App\Services\Settings\Settings::class);
    $whatsapp = app(\App\Services\WhatsApp\WhatsAppLink::class);
@endphp
<x-layouts.app title="Contact et horaires" description="Pâtisserie Les Délices De Chella, Carrefour Gouhoue, Adjagbo, Akassato. Horaires, téléphone, WhatsApp et plan d’accès.">
    <x-page-title title="Nous contacter" subtitle="Pour une commande, une question ou un devis, le plus rapide reste WhatsApp." />

    <div class="grid gap-6 md:grid-cols-2">
        <div class="space-y-4">
            <div class="rounded-2xl bg-white p-4 shadow-sm">
                <h2 class="flex items-center gap-2 font-semibold"><x-ui.icon name="pin" class="h-5 w-5 text-brand-600" />Adresse</h2>
                <p class="mt-1">{{ config('shop.contact.address') }}</p>
            </div>
            <div class="rounded-2xl bg-white p-4 shadow-sm">
                <h2 class="flex items-center gap-2 font-semibold"><x-ui.icon name="clock" class="h-5 w-5 text-brand-600" />Horaires</h2>
                <p class="mt-1 whitespace-pre-line">{{ $settings->get('opening_hours') }}</p>
            </div>
            <div class="rounded-2xl bg-white p-4 shadow-sm">
                <h2 class="flex items-center gap-2 font-semibold"><x-ui.icon name="phone" class="h-5 w-5 text-brand-600" />Téléphone</h2>
                <p class="mt-1"><a href="tel:{{ config('shop.contact.phone') }}" class="hover:text-brand-600">01 53 98 91 41</a> (appels et WhatsApp)</p>
                @if (config('shop.contact.email'))
                    <p class="mt-1"><a href="mailto:{{ config('shop.contact.email') }}" class="break-all hover:text-brand-600">{{ config('shop.contact.email') }}</a></p>
                @endif
            </div>
            <div class="grid gap-2 sm:grid-cols-2">
                <x-button variant="whatsapp" :href="$whatsapp->general()" target="_blank" rel="noopener"><x-ui.icon name="whatsapp" class="h-5 w-5" />WhatsApp</x-button>
                <x-button variant="secondary" href="tel:{{ config('shop.contact.phone') }}"><x-ui.icon name="phone" class="h-5 w-5" />Appeler</x-button>
            </div>
        </div>

        <div class="overflow-hidden rounded-2xl bg-brand-50 shadow-sm">
            @if (config('shop.contact.maps_embed'))
                <iframe src="{{ config('shop.contact.maps_embed') }}" class="h-80 w-full md:h-full" style="border:0" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Plan d’accès"></iframe>
            @else
                <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode('Carrefour Gouhoue Akassato Bénin') }}" target="_blank" rel="noopener" class="flex h-80 flex-col items-center justify-center gap-2 text-brand-700 md:h-full">
                    <x-ui.icon name="pin" class="h-10 w-10" />
                    <span class="font-semibold">Ouvrir dans Google Maps</span>
                </a>
            @endif
        </div>
    </div>
</x-layouts.app>
