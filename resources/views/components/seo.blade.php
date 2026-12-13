@props(['title' => null, 'description' => null, 'image' => null])
@php
    $shop = config('shop.name');
    $fullTitle = $title ? "{$title} | {$shop}" : "{$shop} — Pâtisserie à Akassato (Abomey-Calavi)";
    $description ??= 'Gâteaux d’anniversaire, de mariage et de baptême, viennoiseries, petits fours et traiteur à Akassato. Commandez en ligne, retrait ou livraison.';
    $image ??= asset('images/og-default.jpg');
@endphp
<title>{{ $fullTitle }}</title>
<meta name="description" content="{{ $description }}">
<link rel="canonical" href="{{ url()->current() }}">

{{-- Aperçu soigné lors du partage sur WhatsApp / Facebook --}}
<meta property="og:type" content="website">
<meta property="og:locale" content="fr_FR">
<meta property="og:site_name" content="{{ $shop }}">
<meta property="og:title" content="{{ $fullTitle }}">
<meta property="og:description" content="{{ $description }}">
<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:image" content="{{ $image }}">
<meta name="twitter:card" content="summary_large_image">
