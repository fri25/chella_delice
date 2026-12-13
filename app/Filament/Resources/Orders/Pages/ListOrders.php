<?php

namespace App\Filament\Resources\Orders\Pages;

use App\Enums\OrderStatus;
use App\Filament\Resources\Orders\OrderResource;
use App\Models\Order;
use Filament\Actions\Action;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Builder;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ListOrders extends ListRecords
{
    protected static string $resource = OrderResource::class;

    public function getTabs(): array
    {
        $open = [OrderStatus::Received, OrderStatus::Confirmed, OrderStatus::InPreparation, OrderStatus::Ready];

        return [
            'todo' => Tab::make('À confirmer')
                ->badge(Order::where('status', OrderStatus::Received)->count() ?: null)
                ->badgeColor('warning')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', OrderStatus::Received)),
            'today' => Tab::make('Aujourd’hui')
                ->modifyQueryUsing(fn (Builder $query) => $query->whereDate('scheduled_at', today())->whereIn('status', $open)),
            'week' => Tab::make('7 prochains jours')
                ->modifyQueryUsing(fn (Builder $query) => $query->whereBetween('scheduled_at', [today(), today()->addDays(7)->endOfDay()])->whereIn('status', $open)),
            'all' => Tab::make('Toutes')
                ->modifyQueryUsing(fn (Builder $query) => $query->reorder()->latest()),
        ];
    }

    public function getDefaultActiveTab(): string|int|null
    {
        return Order::where('status', OrderStatus::Received)->exists() ? 'todo' : 'week';
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('export')
                ->label('Exporter (CSV)')
                ->icon(Heroicon::OutlinedArrowDownTray)
                ->color('gray')
                ->action(fn () => $this->exportCsv()),
        ];
    }

    /** Export des commandes filtrées et de l'onglet en cours, lisible dans Excel (UTF-8 + « ; »). */
    private function exportCsv(): StreamedResponse
    {
        $query = $this->getFilteredSortedTableQuery();

        return response()->streamDownload(function () use ($query) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Numéro', 'Reçue le', 'Pour le', 'Mode', 'Zone', 'Client', 'Téléphone', 'Articles', 'Total', 'Payé', 'Statut', 'Paiement'], ';');

            $query->with(['items', 'deliveryZone'])->chunk(200, function ($orders) use ($out) {
                foreach ($orders as $o) {
                    fputcsv($out, [
                        $o->number,
                        $o->created_at->format('d/m/Y H:i'),
                        $o->scheduled_at->format('d/m/Y H:i'),
                        $o->fulfillment->label(),
                        $o->deliveryZone?->name,
                        $o->customer_name,
                        $o->customer_phone,
                        $o->items->map(fn ($i) => "{$i->quantity} x {$i->product_name}".($i->variant_label ? " ({$i->variant_label})" : ''))->implode(' | '),
                        $o->total,
                        $o->amount_paid,
                        $o->status->label(),
                        $o->payment_status->label(),
                    ], ';');
                }
            });

            fclose($out);
        }, 'commandes-'.now()->format('Y-m-d').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
