<?php

namespace App\Services\WhatsApp;

use Illuminate\Support\Facades\Http;

/** WhatsApp Business Cloud API (Meta). Nécessite un numéro WhatsApp Business vérifié. */
class CloudApiWhatsAppNotifier implements WhatsAppNotifier
{
    public function __construct(private string $token, private string $phoneNumberId) {}

    public function send(string $to, string $message): void
    {
        Http::withToken($this->token)
            ->post("https://graph.facebook.com/v21.0/{$this->phoneNumberId}/messages", [
                'messaging_product' => 'whatsapp',
                'to' => preg_replace('/\D/', '', $to),
                'type' => 'text',
                'text' => ['body' => $message],
            ])
            ->throw();
    }
}
