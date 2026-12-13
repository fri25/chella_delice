<x-layouts.app title="Politique de confidentialité">
    <article class="mx-auto max-w-2xl space-y-4 [&_h2]:mt-6 [&_h2]:font-display [&_h2]:text-xl [&_ul]:list-disc [&_ul]:pl-5">
        <x-page-title title="Politique de confidentialité" />

        {{-- MODÈLE À FAIRE VALIDER : conformité au Code du numérique du Bénin (loi n° 2017-20) et formalités APDP. --}}
        <p>{{ config('shop.name') }} respecte votre vie privée. Cette page explique quelles données nous collectons et pourquoi.</p>

        <h2>Données collectées</h2>
        <ul>
            <li>Pour une commande : nom, téléphone, quartier, adresse de livraison, e-mail (facultatif), détails de la commande et photo d’inspiration éventuelle.</li>
            <li>Pour un devis : nom, organisation, téléphone, e-mail, informations sur l’événement.</li>
            <li>Pour un avis : prénom, note et commentaire.</li>
        </ul>

        <h2>Utilisation</h2>
        <p>Ces données servent uniquement à préparer et livrer votre commande, vous contacter à son sujet (WhatsApp, appel, e-mail) et répondre à vos demandes. Elles ne sont ni vendues ni cédées.</p>

        <h2>Paiement</h2>
        <p>Le paiement Mobile Money est réalisé directement chez notre prestataire de paiement. Nous ne recevons ni ne conservons vos informations de paiement.</p>

        <h2>Durée de conservation</h2>
        <p>Les données de commande sont conservées [3 ans] pour le suivi et la comptabilité, puis supprimées.</p>

        <h2>Vos droits</h2>
        <p>Vous pouvez demander l’accès, la rectification ou la suppression de vos données en nous écrivant au 01 53 98 91 41 (WhatsApp)@if (config('shop.contact.email')) ou à {{ config('shop.contact.email') }}@endif.</p>

        <h2>Cookies</h2>
        <p>Le site utilise uniquement les cookies nécessaires à son fonctionnement (panier, sécurité)
            @if (config('services.analytics.enabled')) ainsi qu’un outil de mesure d’audience @endif.</p>
    </article>
</x-layouts.app>
