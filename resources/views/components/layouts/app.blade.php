@props(['title' => null, 'description' => null, 'image' => null, 'noindex' => false, 'whatsapp' => true])
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#f7c948">
    <meta name="format-detection" content="telephone=no">
    @if ($noindex)<meta name="robots" content="noindex">@endif
    <x-seo :title="$title" :description="$description" :image="$image" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <x-analytics />
    {{ $head ?? '' }}
</head>
<body class="flex min-h-screen flex-col overflow-x-clip bg-cream font-sans text-cocoa antialiased">
    <a href="#contenu" class="sr-only focus:not-sr-only focus:absolute focus:left-2 focus:top-2 focus:z-50 focus:rounded focus:bg-white focus:p-2">Aller au contenu</a>

    <x-site-header />

    <main id="contenu" class="mx-auto w-full max-w-6xl flex-1 px-4 pb-28">
        @if (session('status'))
            <x-alert type="success" class="mt-4">{{ session('status') }}</x-alert>
        @endif

        {{ $slot }}
    </main>

    <x-site-footer />

    @if ($whatsapp)
        <x-whatsapp-button />
    @endif
</body>
</html>
