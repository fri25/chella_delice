@php
    use App\Filament\Resources\Orders\OrderResource;
@endphp
<x-filament-panels::page>
    <div class="flex flex-wrap items-center justify-between gap-2">
        <p class="text-sm font-medium text-gray-600 dark:text-gray-300">
            Du {{ $from->translatedFormat('j F') }} au {{ $to->translatedFormat('j F Y') }}
        </p>
        <div class="flex gap-2">
            <x-filament::button color="gray" size="sm" icon="heroicon-o-chevron-left" wire:click="previousWeeks">Avant</x-filament::button>
            <x-filament::button color="gray" size="sm" wire:click="today" :disabled="$this->week === 0">Aujourd’hui</x-filament::button>
            <x-filament::button color="gray" size="sm" icon="heroicon-o-chevron-right" icon-position="after" wire:click="nextWeeks">Après</x-filament::button>
        </div>
    </div>

    <div class="grid gap-3 md:grid-cols-2">
        @foreach ($days as $day)
            @php
                $count = $day['orders']->count();
                $unavailable = $day['blocked'] || $day['closed'];
            @endphp
            <x-filament::section :compact="true" @class(['opacity-70' => $unavailable && ! $count])>
                <x-slot name="heading">
                    <span @class(['text-primary-600' => $day['date']->isToday()])>{{ ucfirst($day['date']->translatedFormat('l j F')) }}</span>
                </x-slot>
                <x-slot name="afterHeader">
                    @if ($day['blocked'])
                        <x-filament::badge color="danger">{{ $day['blocked']->reason->label() }}</x-filament::badge>
                    @elseif ($day['closed'])
                        <x-filament::badge color="gray">Fermé</x-filament::badge>
                    @else
                        <x-filament::badge :color="$count >= $capacity ? 'danger' : ($count ? 'primary' : 'gray')">{{ $count }} / {{ $capacity }}</x-filament::badge>
                    @endif
                </x-slot>

                @forelse ($day['orders'] as $order)
                    <a href="{{ OrderResource::getUrl('view', ['record' => $order]) }}"
                       class="-mx-2 flex items-start justify-between gap-3 rounded-lg px-2 py-2 hover:bg-gray-50 dark:hover:bg-white/5">
                        <div class="min-w-0">
                            <p class="text-sm font-semibold">{{ $order->scheduled_at->format('H\hi') }} · {{ $order->customer_name }}</p>
                            <p class="truncate text-xs text-gray-500">
                                {{ $order->items->map(fn ($i) => "{$i->quantity}× {$i->product_name}")->implode(', ') }}
                            </p>
                        </div>
                        <div class="flex shrink-0 flex-col items-end gap-1">
                            <x-filament::badge :color="$order->status->getColor()" size="sm">{{ $order->status->label() }}</x-filament::badge>
                            <span class="text-xs text-gray-500">{{ $order->fulfillment->label() }}</span>
                        </div>
                    </a>
                @empty
                    <p class="text-sm text-gray-400">{{ $day['blocked']?->note ?? 'Aucune commande' }}</p>
                @endforelse
            </x-filament::section>
        @endforeach
    </div>
</x-filament-panels::page>
