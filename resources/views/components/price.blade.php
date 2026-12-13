@props(['amount', 'from' => false])
<span {{ $attributes }}>@if ($from)à partir de @endif{{ number_format((int) $amount, 0, ',', ' ') }} FCFA</span>
