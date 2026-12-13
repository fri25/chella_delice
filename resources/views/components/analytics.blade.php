{{-- Mesure d'audience, active seulement si ANALYTICS_PROVIDER et ANALYTICS_ID sont renseignés. --}}
@php
    $provider = config('services.analytics.provider');
    $id = config('services.analytics.id');
@endphp
@if (config('services.analytics.enabled') && filled($id))
    @if ($provider === 'plausible')
        <script defer data-domain="{{ $id }}" src="https://plausible.io/js/script.js"></script>
    @elseif ($provider === 'ga4')
        <script async src="https://www.googletagmanager.com/gtag/js?id={{ $id }}"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('js', new Date());
            gtag('config', @js($id));
        </script>
    @endif
@endif
