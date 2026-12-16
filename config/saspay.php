<?php

/*
|--------------------------------------------------------------------------
| SasPay — agrégateur de paiement (Mobile Money / carte)
|--------------------------------------------------------------------------
| Documentation : https://docs.saspay.me/ — spécification OpenAPI :
| https://docs.saspay.me/api-reference/openapi.json
|
| La clé API et le secret de webhook sont lus uniquement depuis
| l'environnement (.env). Ils ne doivent jamais être codés en dur, exposés
| au navigateur ni journalisés.
|
| Le paiement en ligne n'est proposé que si TOUTES les conditions suivantes
| sont réunies :
|   - SASPAY_ENABLED=true et SASPAY_API_KEY renseignée ;
|   - le produit a un prix confirmé (> 0) dans la devise configurée ;
|   - le produit est disponible (pas en rupture) ;
|   - les conditions générales de vente sont publiées.
*/

$environment = strtolower((string) env('SASPAY_ENVIRONMENT', 'sandbox'));

return [
    'enabled' => filter_var(env('SASPAY_ENABLED', false), FILTER_VALIDATE_BOOLEAN),

    // « sandbox » (tests, aucun argent réel) ou « live » (production).
    'environment' => $environment === 'live' ? 'live' : 'sandbox',

    // L'URL de base détermine l'environnement réel côté SasPay (pas le préfixe
    // de la clé). Ne la surcharger que pour un proxy ou un test explicite.
    'base_url' => env('SASPAY_BASE_URL') ?: (
        $environment === 'live'
            ? 'https://api.saspay.me/api/v1'
            : 'https://sandbox-api.saspay.me/api/v1'
    ),

    'api_key' => env('SASPAY_API_KEY'),

    // Secret de signature du webhook (affiché une seule fois dans le tableau
    // de bord SasPay, section Développeur > Webhooks).
    'webhook_secret' => env('SASPAY_WEBHOOK_SECRET'),

    'currency' => strtoupper((string) env('SASPAY_CURRENCY', 'XOF')),
    'country' => strtoupper((string) env('SASPAY_COUNTRY', 'CI')),

    // Délai maximal des appels serveur vers SasPay (secondes).
    'timeout' => (int) env('SASPAY_TIMEOUT', 20),

    // « ADD_ON », « DEDUCTED » ou null pour utiliser le réglage du compte
    // marchand. Sans l'option « Autoriser le choix du mode de frais par l'API »
    // activée dans SasPay, ce champ est ignoré silencieusement par SasPay.
    'fee_charge_mode' => in_array(strtoupper((string) env('SASPAY_FEE_CHARGE_MODE', '')), ['ADD_ON', 'DEDUCTED'], true)
        ? strtoupper((string) env('SASPAY_FEE_CHARGE_MODE'))
        : null,

    // Tolérance maximale (secondes) sur l'horodatage des webhooks.
    'webhook_tolerance' => 300,
];
