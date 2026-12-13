{{-- Illustration de repli (gâteau à étages) quand aucune photo n'est disponible. Purement décorative. --}}
<svg {{ $attributes->merge(['class' => 'pointer-events-none']) }} viewBox="0 0 200 200" aria-hidden="true" focusable="false">
    <ellipse cx="100" cy="168" rx="78" ry="14" fill="#ead9b8"/>
    <ellipse cx="100" cy="162" rx="70" ry="11" fill="#fff"/>
    {{-- étage du bas --}}
    <rect x="42" y="112" width="116" height="50" rx="10" fill="#8f4413"/>
    <path d="M42 122c0-6 4-10 10-10h96c6 0 10 4 10 10v4c-6 0-6 9-12 9s-6-12-12-12-6 16-12 16-6-11-12-11-6 7-12 7-6-13-12-13-6 15-12 15-6-9-12-9-6 6-12 6-4-6-10-6z" fill="#fde58a"/>
    {{-- étage du haut --}}
    <rect x="62" y="74" width="76" height="40" rx="9" fill="#b0561a"/>
    <path d="M62 83c0-5 4-9 9-9h58c5 0 9 4 9 9v3c-5 0-5 8-10 8s-5-10-10-10-5 13-10 13-5-9-10-9-5 6-10 6-5-11-10-11-5 7-10 7z" fill="#fff8ea"/>
    {{-- fruits --}}
    <circle cx="82" cy="72" r="7" fill="#d9363e"/><circle cx="100" cy="68" r="8" fill="#e04850"/><circle cx="118" cy="72" r="7" fill="#d9363e"/>
    <circle cx="91" cy="66" r="4" fill="#3b4a8c"/><circle cx="110" cy="65" r="4" fill="#3b4a8c"/>
    <path d="M100 60c-2-6 2-10 8-10-1 6-4 9-8 10z" fill="#4f8a3a"/>
    {{-- bougie --}}
    <rect x="97" y="38" width="6" height="18" rx="2" fill="#fff" stroke="#f6b955" stroke-width="1.5"/>
    <path d="M100 24c4 5 5 8 3 11-1 2-5 2-6 0-2-3 0-6 3-11z" fill="#f7c948"/>
    {{-- éclats --}}
    <path d="M32 60l3 7 7 3-7 3-3 7-3-7-7-3 7-3z" fill="#fff" opacity=".9"/>
    <path d="M166 44l2 5 5 2-5 2-2 5-2-5-5-2 5-2z" fill="#fff" opacity=".9"/>
</svg>
