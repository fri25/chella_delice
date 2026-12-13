{{-- Bouton WhatsApp flottant, présent sur toutes les pages --}}
<a href="{{ app(\App\Services\WhatsApp\WhatsAppLink::class)->general() }}"
   target="_blank" rel="noopener"
   class="fixed bottom-[max(1rem,env(safe-area-inset-bottom))] right-4 z-40 flex h-14 w-14 items-center justify-center rounded-full bg-[#25D366] text-white shadow-lg shadow-black/20 transition hover:scale-105"
   aria-label="Nous écrire sur WhatsApp">
    <x-ui.icon name="whatsapp" class="h-8 w-8" />
</a>
