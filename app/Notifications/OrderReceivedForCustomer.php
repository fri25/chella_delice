<?php

namespace App\Notifications;

use App\Filament\Resources\Orders\Schemas\OrderInfolist;
use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/** Récapitulatif envoyé au client par e-mail (s'il en a fourni un). */
class OrderReceivedForCustomer extends Notification
{
    use Queueable;

    public function __construct(public Order $order) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $o = $this->order->loadMissing(['items', 'deliveryZone']);
        $fcfa = fn (int $n) => number_format($n, 0, ',', ' ').' FCFA';

        $mail = (new MailMessage)
            ->subject("Votre commande {$o->number} — ".config('shop.name'))
            ->greeting("Merci {$o->customer_name} !")
            ->line('Votre commande a bien été reçue. Nous vous la confirmons très vite sur WhatsApp.')
            ->line("**Commande {$o->number}**");

        foreach ($o->items as $item) {
            $details = OrderInfolist::customizationLines($item);
            $mail->line("• {$item->quantity} × {$item->product_name}".($item->variant_label ? " ({$item->variant_label})" : '')
                .' — '.$fcfa($item->line_total).($details ? ' — '.implode(', ', $details) : ''));
        }

        $mail->line('**'.$o->fulfillment->label().'** : '.ucfirst($o->scheduled_at->translatedFormat('l j F Y à H\hi'))
            .($o->deliveryZone ? " — {$o->deliveryZone->name}, {$o->delivery_address}" : ' — '.config('shop.contact.address')))
            ->line('Total : **'.$fcfa($o->total).'**'.($o->amount_paid ? ' · déjà payé : '.$fcfa($o->amount_paid).' · reste : '.$fcfa($o->balanceDue()) : ''))
            ->action('Suivre ma commande', route('orders.track', [$o, 't' => $o->tracking_token]))
            ->line('Une question ? Répondez à cet e-mail ou écrivez-nous sur WhatsApp au 01 53 98 91 41.');

        return $mail;
    }
}
