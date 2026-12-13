<?php

namespace App\Filament\Resources\Orders\Pages;

use App\Filament\Resources\Orders\OrderResource;
use App\Filament\Resources\Orders\OrderStatusActions;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Resources\Pages\ViewRecord;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Model;

class ViewOrder extends ViewRecord
{
    protected static string $resource = OrderResource::class;

    public function getTitle(): string
    {
        return 'Commande '.$this->getRecord()->number;
    }

    protected function getHeaderActions(): array
    {
        $actions = OrderStatusActions::make();

        // L'annulation est rangée dans le menu secondaire pour éviter les erreurs de doigt.
        $cancel = array_pop($actions);

        return [
            ...$actions,
            ActionGroup::make([
                Action::make('print')
                    ->label('Imprimer le bon')
                    ->icon(Heroicon::OutlinedPrinter)
                    ->url(fn () => route('filament.admin.orders.print', $this->getRecord()), shouldOpenInNewTab: true),
                $cancel,
            ]),
        ];
    }

    protected function resolveRecord(int|string $key): Model
    {
        return parent::resolveRecord($key)->load(['items', 'payments', 'statusHistory.user', 'deliveryZone', 'promoCode']);
    }
}
