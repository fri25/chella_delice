<?php

namespace App\Listeners;

use App\Events\OrderPlaced;
use App\Notifications\OrderReceivedForCustomer;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Notification;

class SendOrderConfirmationToCustomer implements ShouldQueue
{
    public function handle(OrderPlaced $event): void
    {
        if ($email = $event->order->customer_email) {
            Notification::route('mail', [$email => $event->order->customer_name])
                ->notify(new OrderReceivedForCustomer($event->order));
        }
    }
}
