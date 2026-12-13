<?php

namespace App\Filament\Resources\Orders;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Services\Orders\OrderService;
use DomainException;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;

/** Une action par statut cible ; seules les transitions autorisées sont visibles. */
class OrderStatusActions
{
    private const VERBS = [
        'confirmed' => ['Confirmer', Heroicon::OutlinedCheckCircle],
        'in_preparation' => ['Passer en préparation', Heroicon::OutlinedFire],
        'ready' => ['Marquer prête', Heroicon::OutlinedGift],
        'delivered' => ['Marquer livrée / retirée', Heroicon::OutlinedTruck],
        'cancelled' => ['Annuler la commande', Heroicon::OutlinedXCircle],
    ];

    /** @return list<Action> */
    public static function make(): array
    {
        $actions = [];

        foreach (self::VERBS as $value => [$label, $icon]) {
            $target = OrderStatus::from($value);
            $cancel = $target === OrderStatus::Cancelled;

            $actions[] = Action::make("status_{$value}")
                ->label($label)
                ->icon($icon)
                ->color($cancel ? 'danger' : $target->getColor())
                ->visible(fn (Order $record) => $record->status->canTransitionTo($target))
                ->requiresConfirmation($cancel)
                ->schema($cancel ? [Textarea::make('note')->label('Motif (facultatif)')] : [])
                ->action(function (Order $record, array $data) use ($target) {
                    try {
                        app(OrderService::class)->transition($record, $target, auth()->user(), $data['note'] ?? null);
                        Notification::make()->success()->title("Commande {$record->number} : {$target->label()}")->send();
                    } catch (DomainException $e) {
                        Notification::make()->danger()->title($e->getMessage())->send();
                    }
                });
        }

        return $actions;
    }
}
