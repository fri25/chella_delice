<?php

namespace App\Listeners;

use App\Events\OrderPlaced;
use App\Models\User;
use App\Notifications\NewOrderForAdmin;
use App\Services\WhatsApp\WhatsAppNotifier;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Notification;

/** Alerte WhatsApp + e-mail + notification back-office à chaque nouvelle commande. */
class NotifyShopOfNewOrder implements ShouldQueue
{
    public function __construct(private WhatsAppNotifier $whatsapp) {}

    public function handle(OrderPlaced $event): void
    {
        $order = $event->order->loadMissing('items');

        Notification::send(User::all(), new NewOrderForAdmin($order));

        $this->whatsapp->send(
            config('shop.whatsapp.admin_number'),
            "🎂 Nouvelle commande {$order->number}\n"
            ."{$order->customer_name} — {$order->customer_phone}\n"
            .'Pour le '.$order->scheduled_at->translatedFormat('j F à H\hi')."\n"
            .'Total : '.number_format($order->total, 0, ',', ' ').' FCFA'
            .($order->amount_paid ? ' (payé : '.number_format($order->amount_paid, 0, ',', ' ').')' : ''),
        );
    }
}
