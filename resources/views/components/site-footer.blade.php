<footer class="relative mt-10 bg-cocoa text-cream">
    <x-ui.torn-edge flip class="absolute inset-x-0 -top-px text-cream" />
    <div class="mx-auto grid max-w-6xl gap-8 px-4 pb-10 pt-16 text-sm md:grid-cols-4">
        <div class="md:col-span-2">
            <p class="font-display text-2xl font-bold text-sun">{{ config('shop.name') }}</p>
            <p class="mt-2 max-w-sm text-cream/70">Gâteaux d’anniversaire, de mariage et de baptême, viennoiseries, petits fours et service traiteur, préparés avec amour à Akassato.</p>
        </div>
        <div class="space-y-2">
            <p class="font-semibold text-sun">Nous trouver</p>
            <p class="flex gap-2"><x-ui.icon name="pin" class="h-4 w-4 shrink-0 translate-y-0.5" />{{ config('shop.contact.address') }}</p>
            <p class="flex gap-2"><x-ui.icon name="phone" class="h-4 w-4 shrink-0 translate-y-0.5" /><a href="tel:{{ config('shop.contact.phone') }}" class="hover:text-sun">01 53 98 91 41</a></p>
        </div>
        <div class="space-y-2">
            <p class="font-semibold text-sun">Suivez-nous</p>
            @if (config('shop.contact.facebook'))
                <p><a href="{{ config('shop.contact.facebook') }}" rel="noopener" target="_blank" class="hover:text-sun">Facebook</a></p>
            @endif
            <p><a href="{{ config('shop.contact.tiktok') }}" rel="noopener" target="_blank" class="hover:text-sun">TikTok</a></p>
            <p class="pt-2"><a href="{{ route('pages.about') }}" class="hover:text-sun">À propos</a></p>
            <p><a href="{{ route('pages.prices') }}" class="hover:text-sun">Grille tarifaire</a></p>
        </div>
    </div>
    <div class="border-t border-cream/10">
        <div class="mx-auto flex max-w-6xl flex-wrap justify-between gap-2 px-4 py-4 text-xs text-cream/60">
            <p>© {{ date('Y') }} {{ config('shop.name') }}</p>
            <p class="flex gap-4">
                <a href="{{ route('pages.legal') }}" class="hover:text-sun">Mentions légales</a>
                <a href="{{ route('pages.privacy') }}" class="hover:text-sun">Confidentialité</a>
            </p>
        </div>
    </div>
</footer>
