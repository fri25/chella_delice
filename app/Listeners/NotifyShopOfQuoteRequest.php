<?php

namespace App\Listeners;

use App\Events\QuoteRequested;
use App\Models\User;
use App\Notifications\NewQuoteForAdmin;
use App\Services\WhatsApp\WhatsAppNotifier;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Notification;

class NotifyShopOfQuoteRequest implements ShouldQueue
{
    public function __construct(private WhatsAppNotifier $whatsapp) {}

    public function handle(QuoteRequested $event): void
    {
        $q = $event->quote;

        Notification::send(User::all(), new NewQuoteForAdmin($q));

        $this->whatsapp->send(
            config('shop.whatsapp.admin_number'),
            "📋 Nouvelle demande de devis\n{$q->name}".($q->organization ? " ({$q->organization})" : '')." — {$q->phone}\n"
            .($q->event_type ? "{$q->event_type} " : '').($q->event_date ? 'le '.$q->event_date->translatedFormat('j F Y') : '')
            .($q->guests ? " · {$q->guests} pers." : ''),
        );
    }
}
