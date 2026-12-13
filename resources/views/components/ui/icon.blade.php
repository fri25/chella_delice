@props(['name'])
{{-- Icônes SVG en ligne (aucune requête réseau). Trait 1.75, taille via classes. --}}
<svg {{ $attributes->merge(['class' => 'h-5 w-5', 'aria-hidden' => 'true']) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
    @switch($name)
        @case('cart')<path d="M3 4h2l2.4 11.2a1 1 0 0 0 1 .8h8.9a1 1 0 0 0 1-.8L20 8H6"/><circle cx="9" cy="20" r="1.3"/><circle cx="17" cy="20" r="1.3"/>@break
        @case('menu')<path d="M4 7h16M4 12h16M4 17h16"/>@break
        @case('close')<path d="M6 6l12 12M18 6L6 18"/>@break
        @case('search')<circle cx="11" cy="11" r="6.5"/><path d="M20 20l-4.2-4.2"/>@break
        @case('check')<path d="M5 12.5l4.5 4.5L19 7.5"/>@break
        @case('trash')<path d="M4 7h16M10 11v6M14 11v6M6 7l1 12a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1l1-12M9 7V4h6v3"/>@break
        @case('clock')<circle cx="12" cy="12" r="8.5"/><path d="M12 7.5V12l3 2"/>@break
        @case('pin')<path d="M12 21s-7-6.2-7-11.5A7 7 0 0 1 19 9.5C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/>@break
        @case('phone')<path d="M5 4h3.5l1.5 4-2 1.5a11 11 0 0 0 6.5 6.5l1.5-2 4 1.5V19a1 1 0 0 1-1 1A16 16 0 0 1 4 5a1 1 0 0 1 1-1z"/>@break
        @case('truck')<path d="M3 6h11v10H3zM14 10h4l3 3v3h-7"/><circle cx="7" cy="18" r="1.8"/><circle cx="17.5" cy="18" r="1.8"/>@break
        @case('store')<path d="M4 9l1.5-5h13L20 9M4 9v11h16V9M4 9h16M9 20v-6h6v6"/>@break
        @case('star')<path d="M12 3.5l2.6 5.3 5.9.9-4.3 4.1 1 5.8L12 16.9l-5.2 2.7 1-5.8L3.5 9.7l5.9-.9z" fill="currentColor" stroke="none"/>@break
        @case('chevron-right')<path d="M9 6l6 6-6 6"/>@break
        @case('chevron-left')<path d="M15 6l-6 6 6 6"/>@break
        @case('whatsapp')<path d="M12 3a9 9 0 0 0-7.8 13.5L3 21l4.6-1.2A9 9 0 1 0 12 3z"/><path d="M8.8 8.3c.2-.5.5-.5.8-.5h.5c.2 0 .4 0 .6.5l.7 1.7c.1.2 0 .4-.1.6l-.5.6c-.1.1-.2.3 0 .5.5.9 1.4 1.8 2.4 2.3.2.1.4.1.5-.1l.6-.7c.2-.2.4-.2.6-.1l1.6.8c.2.1.4.2.4.4 0 .5-.2 1.2-.8 1.6-.6.4-1.6.6-3.6-.4a9 9 0 0 1-3.5-3.6c-.7-1.4-.6-2.5-.2-3.6z" fill="currentColor" stroke="none"/>@break
        @case('upload')<path d="M12 16V4M7 9l5-5 5 5M4 16v3a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1v-3"/>@break
        @case('gift')<path d="M4 11h16v9H4zM3 7h18v4H3zM12 7v13M12 7c-2-3-5.5-3-5.5-1S9 7 12 7zm0 0c2-3 5.5-3 5.5-1S15 7 12 7z"/>@break
    @endswitch
</svg>
