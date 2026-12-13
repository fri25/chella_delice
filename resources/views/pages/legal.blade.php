<x-layouts.app title="Mentions légales">
    <article class="mx-auto max-w-2xl space-y-4 [&_h2]:mt-6 [&_h2]:font-display [&_h2]:text-xl">
        <x-page-title title="Mentions légales" />

        {{-- MODÈLE À COMPLÉTER avec la cliente : les éléments entre crochets sont à renseigner. --}}
        <h2>Éditeur du site</h2>
        <p>{{ config('shop.name') }} — [forme juridique, n° IFU / RCCM]<br>
            {{ config('shop.contact.address') }}<br>
            Téléphone : 01 53 98 91 41<br>
            @if (config('shop.contact.email'))E-mail : {{ config('shop.contact.email') }}<br>@endif
            Responsable de la publication : [nom de la responsable]</p>

        <h2>Hébergement</h2>
        <p>[Nom de l’hébergeur, adresse, téléphone]</p>

        <h2>Paiements</h2>
        <p>Les paiements en ligne sont traités par un prestataire agréé ([FedaPay / KkiaPay]). Aucune donnée de paiement n’est conservée sur ce site.</p>

        <h2>Propriété intellectuelle</h2>
        <p>Les textes, photos et logos de ce site appartiennent à {{ config('shop.name') }}. Toute reproduction sans autorisation est interdite.</p>

        <h2>Données personnelles</h2>
        <p>Voir notre <a href="{{ route('pages.privacy') }}" class="text-brand-700 underline">politique de confidentialité</a>.</p>
    </article>
</x-layouts.app>
