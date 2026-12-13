@props(['order'])
@php
    use App\Enums\OrderStatus;

    $steps = [OrderStatus::Received, OrderStatus::Confirmed, OrderStatus::InPreparation, OrderStatus::Ready, OrderStatus::Delivered];
    $current = array_search($order->status, $steps, true);
@endphp
@if ($order->status === OrderStatus::Cancelled)
    <x-alert type="error">Cette commande a été annulée. Pour toute question, écrivez-nous sur WhatsApp.</x-alert>
@elseif ($order->status === OrderStatus::PendingPayment)
    <x-alert>En attente du paiement de l’acompte.</x-alert>
@else
    <ol class="flex justify-between" aria-label="Avancement de la commande">
        @foreach ($steps as $i => $step)
            @php($done = $i <= $current)
            <li class="relative flex flex-1 flex-col items-center text-center" @if ($i === $current) aria-current="step" @endif>
                @if (! $loop->first)
                    <span @class(['absolute right-1/2 top-4 h-0.5 w-full -translate-y-1/2', 'bg-brand-500' => $done, 'bg-cocoa/10' => ! $done])></span>
                @endif
                <span @class([
                    'relative z-10 flex h-8 w-8 items-center justify-center rounded-full text-sm font-bold',
                    'bg-brand-600 text-white' => $done,
                    'bg-white text-cocoa/40 ring-2 ring-cocoa/10' => ! $done,
                    'ring-4 ring-brand-200' => $i === $current,
                ])>
                    @if ($done)<x-ui.icon name="check" class="h-4 w-4" />@else{{ $i + 1 }}@endif
                </span>
                <span @class(['mt-1.5 text-[11px] leading-tight md:text-xs', 'font-semibold text-brand-700' => $i === $current, 'text-cocoa/60' => $i !== $current])>
                    {{ $step === OrderStatus::Delivered && $order->fulfillment === \App\Enums\FulfillmentType::Pickup ? 'Retirée' : $step->label() }}
                </span>
            </li>
        @endforeach
    </ol>
@endif
