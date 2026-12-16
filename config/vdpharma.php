<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Identité de la société
    |--------------------------------------------------------------------------
    | Valeurs de secours. Les valeurs affichées sur le site proviennent de la
    | table site_settings (modifiable dans /admin). Ne jamais coder en dur des
    | coordonnées dans les vues.
    */
    'company' => [
        'legal_name' => 'Vert Distribution SARL.U',
        'site_name' => 'VD Pharma',
        'address' => 'Cocody Riviera Attoban, Abidjan, Côte d’Ivoire',
        'order_phone' => '+225 07 77 05 70 15',
        'contact_phone' => '+225 07 99 10 76 43',
        'email' => 'vertdistributionsarl@gmail.com',
        'whatsapp_order_number' => env('WHATSAPP_ORDER_NUMBER', '2250777057015'),
        'site_url' => 'https://vdpharma.com',
        'brand_url' => 'https://www.diabliss.eu/en',
        'hours' => 'Lundi – samedi, 8 h – 18 h',
    ],

    'delivery' => [
        'zones' => 'Abidjan et environs — zones à confirmer avec le service commandes.',
        'note' => 'Frais et délais de livraison confirmés par WhatsApp avant toute expédition.',
    ],

    'seo' => [
        'default_title' => 'VD Pharma — Diabliss à Abidjan | Vert Distribution SARL.U',
        'default_description' => 'Découvrez Diabliss, sucre de canne aux extraits de plantes, distribué à Abidjan par Vert Distribution SARL.U. Formats 500 g et 200 g, commande par WhatsApp.',
        'locality' => 'Abidjan',
        'region' => 'Côte d’Ivoire',
    ],

    'social' => [
        'facebook' => null,
        'instagram' => null,
        'tiktok' => null,
    ],

    /*
    |--------------------------------------------------------------------------
    | Administration
    |--------------------------------------------------------------------------
    | Aucun identifiant n'est codé en dur. Le seeder AdminUserSeeder lit ces
    | valeurs (issues du .env) pour créer le premier compte administrateur.
    */
    'admin' => [
        'email' => env('ADMIN_EMAIL'),
        'password' => env('ADMIN_PASSWORD'),
        'name' => env('ADMIN_NAME', 'Administrateur VD Pharma'),
    ],
];
