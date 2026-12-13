<x-layouts.app title="Traiteur et devis" description="Petits fours, mignardises, buffets et grandes quantités pour entreprises, églises et associations. Demandez votre devis aux Délices De Chella.">
    <div class="grid gap-8 md:grid-cols-2">
        <div>
            <x-page-title title="Traiteur & grandes quantités" subtitle="Mariage, séminaire, culte, fête d’association : dites-nous en plus, nous vous envoyons un devis sur mesure sous 48 h." />
            <ul class="space-y-3 text-sm">
                <li class="flex gap-3"><x-ui.icon name="check" class="h-5 w-5 shrink-0 text-brand-600" />Petits fours sucrés et salés, mignardises</li>
                <li class="flex gap-3"><x-ui.icon name="check" class="h-5 w-5 shrink-0 text-brand-600" />Buffets, cocktails et pauses-café</li>
                <li class="flex gap-3"><x-ui.icon name="check" class="h-5 w-5 shrink-0 text-brand-600" />Viennoiseries et snacks en grande quantité</li>
                <li class="flex gap-3"><x-ui.icon name="check" class="h-5 w-5 shrink-0 text-brand-600" />Livraison à Akassato, Abomey-Calavi, Cotonou…</li>
            </ul>
        </div>

        <form method="POST" action="{{ route('quotes.store') }}" class="space-y-3 rounded-2xl bg-white p-4 shadow-sm md:mt-8">
            @csrf
            <x-honeypot />
            <div class="grid gap-3 sm:grid-cols-2">
                <x-field name="name" label="Nom et prénom" required autocomplete="name" />
                <x-field name="organization" label="Entreprise / église / association" />
                <x-field name="phone" label="Téléphone WhatsApp" type="tel" inputmode="tel" required autocomplete="tel" />
                <x-field name="email" label="E-mail (facultatif)" type="email" autocomplete="email" />
                <x-field name="event_type" label="Type d’événement" placeholder="Mariage, séminaire…" />
                <x-field name="event_date" label="Date de l’événement" type="date" min="{{ now()->addDay()->toDateString() }}" />
                <x-field name="guests" label="Nombre de personnes" type="number" min="1" inputmode="numeric" />
                <x-field name="budget" label="Budget indicatif (FCFA)" type="number" min="0" step="1000" inputmode="numeric" />
            </div>
            <x-field name="message" label="Votre demande" type="textarea" required maxlength="2000" placeholder="Ce que vous souhaitez servir, horaires, lieu…" />
            <x-button size="lg" class="w-full">Envoyer ma demande</x-button>
        </form>
    </div>
</x-layouts.app>
