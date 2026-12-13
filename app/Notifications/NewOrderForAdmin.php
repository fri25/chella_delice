<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewOrderForAdmin extends Notification
{
    use Queueable;

    public function __construct(public Order $order) {}

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $o = $this->order;

        return (new MailMessage)
            ->subject("Nouvelle commande {$o->number}")
            ->greeting('Nouvelle commande !')
            ->line("{$o->customer_name} — {$o->customer_phone}")
            ->line('Pour le '.$o->scheduled_at->translatedFormat('l j F à H\hi').' ('.$o->fulfillment->label().')')
            ->line('Total : '.number_format($o->total, 0, ',', ' ').' FCFA');
    }

    /** Format attendu par les notifications de base de données de Filament. */
    public function toDatabase(object $notifiable): array
    {
        return \Filament\Notifications\Notification::make()
            ->title("Nouvelle commande {$this->order->number}")
            ->body("{$this->order->customer_name} — ".number_format($this->order->total, 0, ',', ' ').' FCFA')
            ->getDatabaseMessage();
    }
}
