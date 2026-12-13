<x-layouts.app title="Suivre ma commande" noindex>
    <div class="mx-auto max-w-md">
        <x-page-title title="Suivre ma commande" subtitle="Indiquez votre numéro de commande et le téléphone utilisé lors de la commande." />

        <form method="GET" action="{{ route('orders.lookup') }}" class="space-y-4 rounded-2xl bg-white p-4 shadow-sm">
            <x-field name="numero" label="Numéro de commande" placeholder="CHD-{{ date('Y') }}-00042" required autocapitalize="characters" :value="request('numero')" />
            <x-field name="telephone" label="Téléphone" type="tel" inputmode="tel" required :value="request('telephone')" />
            <x-button class="w-full">Voir ma commande</x-button>
        </form>
    </div>
</x-layouts.app>
