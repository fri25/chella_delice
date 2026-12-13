<?php

namespace App\Services\WhatsApp;

use Illuminate\Support\Facades\Log;

/** Pilote de développement : écrit le message dans le journal au lieu de l'envoyer. */
class LogWhatsAppNotifier implements WhatsAppNotifier
{
    public function send(string $to, string $message): void
    {
        Log::info("[WhatsApp → {$to}] {$message}");
    }
}
