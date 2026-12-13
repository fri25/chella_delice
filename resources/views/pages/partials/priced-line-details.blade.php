{{-- Détail d'une ligne chiffrée (App\Services\Pricing\PricedLine) : taille, options, personnalisation. --}}
<ul class="mt-0.5 space-y-0.5 text-xs text-cocoa/70">
    @if ($priced->variant)
        <li>{{ $priced->variant->label }}</li>
    @endif
    @foreach ($priced->options as $option)
        <li>{{ $option->group->name }} : {{ $option->label }}@if ($option->price_delta) (+{{ number_format($option->price_delta, 0, ',', ' ') }} F)@endif</li>
    @endforeach
    @if ($priced->line->message)
        <li>Texte : « {{ $priced->line->message }} »</li>
    @endif
    @if ($priced->line->theme)
        <li>Thème : {{ \Illuminate\Support\Str::limit($priced->line->theme, 80) }}</li>
    @endif
    @if ($priced->line->inspirationPhoto)
        <li>Photo d’inspiration jointe</li>
    @endif
</ul>
