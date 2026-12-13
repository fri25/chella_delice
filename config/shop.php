<?php

/*
| Réglages par défaut de la boutique. Les valeurs modifiables par la pâtissière
| (acompte, seuils, horaires…) sont surchargées par la table `settings`
| via App\Services\Settings\Settings.
*/

return [

    'name' => 'Les Délices De Chella',
    'currency' => 'FCFA',
    'currency_code' => 'XOF',

    'contact' => [
        'phone' => env('SHOP_PHONE', '+2290153989141'),
        'whatsapp' => env('SHOP_WHATSAPP', '2290153989141'),
        'email' => env('SHOP_EMAIL'),
        'address' => 'Carrefour Gouhoue, Adjagbo, Akassato (Ouémé, Bénin)',
        'facebook' => env('SHOP_FACEBOOK_URL'),
        'tiktok' => 'https://www.tiktok.com/@les.delices.de.chella',
        'maps_embed' => env('SHOP_MAPS_EMBED_URL'),
    ],

    // Chemin privé du back-office (ne pas laisser « admin » en production).
    'admin_path' => env('ADMIN_PATH', 'gestion'),

    'orders' => [
        'number_prefix' => 'CHD',
        'deposit_rate' => 50,                // % d'acompte par défaut
        'pay_on_pickup_max' => 15000,        // FCFA : au-delà, acompte obligatoire
        'unpaid_expiry_hours' => 24,         // annulation auto des commandes non payées
        'daily_capacity' => 10,              // commandes sur mesure max par jour
        'default_min_lead_hours' => 24,
        // Créneaux de retrait / livraison proposés (à confirmer avec la cliente).
        'time_slots' => ['start' => '08:00', 'end' => '19:00', 'step_minutes' => 30],
        'closed_weekdays' => [],              // 1 = lundi … 7 = dimanche
    ],

    // Durée de conservation des données personnelles (commandes terminées, devis),
    // ensuite anonymisées par la commande planifiée `privacy:purge`.
    'retention_months' => (int) env('DATA_RETENTION_MONTHS', 24),

    // Texte affiché sur la page contact (modifiable ensuite dans les réglages du back-office).
    'opening_hours' => "Lundi – samedi : 8h – 19h\nDimanche : sur commande",

    'payments' => [
        'provider' => env('PAYMENT_PROVIDER', 'fedapay'), // fedapay | kkiapay | fake
        'fedapay' => [
            'public_key' => env('FEDAPAY_PUBLIC_KEY'),
            'secret_key' => env('FEDAPAY_SECRET_KEY'),
            'webhook_secret' => env('FEDAPAY_WEBHOOK_SECRET'),
            'webhook_header' => env('FEDAPAY_WEBHOOK_HEADER', 'X-FEDAPAY-SIGNATURE'),
            'environment' => env('FEDAPAY_ENV', 'sandbox'),
        ],
        'kkiapay' => [
            'public_key' => env('KKIAPAY_PUBLIC_KEY'),
            'private_key' => env('KKIAPAY_PRIVATE_KEY'),
            'secret' => env('KKIAPAY_SECRET'),
            'sandbox' => env('KKIAPAY_SANDBOX', true),
        ],
    ],

    'whatsapp' => [
        'driver' => env('WHATSAPP_DRIVER', 'log'), // log | cloud_api
        'admin_number' => env('WHATSAPP_ADMIN_NUMBER', '2290153989141'),
        'cloud_api' => [
            'token' => env('WHATSAPP_CLOUD_TOKEN'),
            'phone_number_id' => env('WHATSAPP_CLOUD_PHONE_ID'),
        ],
    ],

    'images' => [
        'sizes' => ['thumb' => 400, 'medium' => 800, 'large' => 1600],
        'quality' => 75,
        'max_upload_kb' => 5120,
    ],

];
