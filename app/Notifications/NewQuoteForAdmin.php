<?php

namespace App\Notifications;

use App\Models\QuoteRequest;
use Filament\Notifications\Notification as FilamentNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Str;

class NewQuoteForAdmin extends Notification
{
    use Queueable;

    public function __construct(public QuoteRequest $quote) {}

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $q = $this->quote;

        return (new MailMessage)
            ->subject("Demande de devis : {$q->name}")
            ->line("{$q->name}".($q->organization ? " — {$q->organization}" : '')." — {$q->phone}")
            ->line(trim(($q->event_type ?? '').' '.($q->event_date?->translatedFormat('j F Y') ?? '').($q->guests ? " · {$q->guests} personnes" : '')))
            ->line($q->message);
    }

    public function toDatabase(object $notifiable): array
    {
        return FilamentNotification::make()
            ->title("Demande de devis : {$this->quote->name}")
            ->body(Str::limit($this->quote->message, 100))
            ->getDatabaseMessage();
    }
}
