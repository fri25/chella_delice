<?php

namespace App\Services\WhatsApp;

/** Envoi automatique de messages WhatsApp (alertes à la pâtissière). */
interface WhatsAppNotifier
{
    public function send(string $to, string $message): void;
}
