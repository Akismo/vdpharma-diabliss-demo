<?php

namespace App\Console\Commands;

use App\Models\Product;
use App\Services\Payments\PaymentManager;
use App\Services\SasPay\SasPayClient;
use App\Services\SasPay\SasPayException;
use Illuminate\Console\Command;

class SasPayCheckCommand extends Command
{
    protected $signature = 'saspay:check
                            {--offline : Ne pas contacter l’API SasPay (vérifie seulement la configuration locale)}';

    protected $description = 'Vérifie la configuration SasPay (clé, environnement, webhook, produits payables en ligne, réseaux)';

    public function handle(SasPayClient $client, PaymentManager $payments): int
    {
        $this->info('Vérification de la configuration SasPay');
        $this->newLine();

        $enabled = (bool) config('saspay.enabled');
        $environment = $client->environment();
        $key = (string) config('saspay.api_key');
        $secret = (string) config('saspay.webhook_secret');
        $currency = strtoupper((string) config('saspay.currency', 'XOF'));
        $country = strtoupper((string) config('saspay.country', 'CI'));

        $ok = true;
        $this->line('Paiement en ligne activé (SASPAY_ENABLED) : '.($enabled ? 'oui' : 'non'));
        $this->line('Environnement : '.$environment.' — '.$client->baseUrl());
        $this->line('Devise / pays : '.$currency.' / '.$country);
        $this->line('URL publique (APP_URL) : '.config('app.url'));

        if ($client->isLive() && ! str_starts_with((string) config('app.url'), 'https://')) {
            $this->warn('  ⚠ En production, APP_URL doit être une URL https publique : sinon SasPay ne pourra pas renvoyer le client ni livrer les webhooks.');
            $ok = false;
        }

        if ($key === '') {
            $this->warn('Clé API (SASPAY_API_KEY) : absente.');
            if ($enabled) {
                $ok = false;
            }
        } else {
            $label = match (true) {
                str_starts_with($key, 'sk_live_') => 'sk_live_… (production)',
                str_starts_with($key, 'sk_test_') => 'sk_test_… (test)',
                default => 'clé renseignée',
            };
            $this->line('Clé API (SASPAY_API_KEY) : '.$label);

            if (! $client->keyMatchesEnvironment()) {
                $this->warn(
                    '  ⚠ Le préfixe de la clé ne correspond pas à l’environnement « '.$environment.' ». '
                    .'Rappel : l’URL de base détermine l’environnement réel côté SasPay (une clé sk_test_ sur api.saspay.me traite de l’argent réel).'
                );
            }
        }

        if ($secret === '') {
            $this->warn('Secret de webhook (SASPAY_WEBHOOK_SECRET) : absent — tous les webhooks seront refusés (403).');
            if ($enabled) {
                $ok = false;
            }
        } else {
            $this->line('Secret de webhook (SASPAY_WEBHOOK_SECRET) : renseigné.');
        }

        $this->line('URL de webhook à déclarer dans le tableau de bord SasPay : '.route('webhooks.saspay'));
        $this->line('Événements recommandés : transaction.success, transaction.failed, transaction.cancelled, webhook.test');
        $this->newLine();

        $this->info('Conditions d’affichage du paiement en ligne');
        $this->line('CGV publiées : '.($payments->termsPublished() ? 'oui' : 'non (à publier depuis /admin > Pages)'));
        $this->line('Produits publiés :');
        foreach (Product::query()->published()->ordered()->get() as $product) {
            $available = $payments->onlinePaymentAvailableFor($product);
            $reason = match (true) {
                $available => 'paiement en ligne possible',
                $product->price_status !== Product::PRICE_CONFIRMED || (int) $product->price_amount <= 0 => 'prix à confirmer',
                $product->availability_status === Product::AVAILABILITY_OUT => 'rupture de stock',
                strtoupper((string) $product->currency) !== $currency => 'devise différente de '.$currency,
                ! $payments->termsPublished() => 'CGV non publiées',
                default => 'non disponible',
            };
            $this->line('  - '.$product->name.' : '.($available ? 'OUI' : 'NON').' ('.$reason.')');
        }
        $this->newLine();

        if ($this->option('offline')) {
            $this->comment('Option --offline : aucun appel réseau effectué.');

            return $ok ? self::SUCCESS : self::FAILURE;
        }

        $reachable = true;

        // 1) Référentiel public (sans authentification).
        try {
            $countries = $client->countries();
            $this->line('API SasPay joignable (GET /countries/) : oui ('.count($countries).' entrée(s)).');
        } catch (SasPayException $e) {
            $reachable = false;
            $this->error('API SasPay injoignable (GET /countries/) : '.$e->getMessage());
        }

        // 2) Tarifs et réseaux du compte marchand (authentifié).
        if ($key !== '') {
            try {
                $rates = $client->myRates();
                $countryRates = array_values(array_filter(
                    $rates,
                    fn ($rate) => is_array($rate) && strtoupper((string) ($rate['country_code'] ?? '')) === $country
                ));

                if ($countryRates === []) {
                    $this->warn('Aucun réseau retourné par GET /pricing/my-rates/ pour le pays '.$country.'.');
                } else {
                    $this->info('Réseaux disponibles pour '.$country.' (GET /pricing/my-rates/) :');
                    foreach ($countryRates as $rate) {
                        $payin = $rate['payin'] ?? [];
                        $tier = $payin['tiers'][0] ?? [];
                        $line = sprintf(
                            '  - %s (%s) : %s%s',
                            $rate['network_code'] ?? '?',
                            $rate['network_name'] ?? '?',
                            ! empty($payin['available']) ? 'payin disponible' : 'payin indisponible',
                            ! empty($payin['otp_required']) ? ' · OTP pré-paiement requis' : ''
                        );
                        if ($tier !== [] && isset($tier['percent'])) {
                            $line .= ' · frais '.$tier['percent'].' %'
                                .(isset($tier['fixed']) ? ' + '.$tier['fixed'] : '')
                                .' ('.($tier['fee_charge_mode'] ?? 'mode compte').')';
                        }
                        $this->line($line);
                    }
                }
            } catch (SasPayException $e) {
                $ok = false;
                $this->error('GET /pricing/my-rates/ en échec (HTTP '.$e->status.', '.$e->errorCode.') : '.$e->getMessage());
            }
        }

        if (! $reachable) {
            $ok = false;
        }

        $this->newLine();
        if (! $enabled) {
            $this->warn('SASPAY_ENABLED=false : le paiement en ligne reste masqué sur le site.');
        }

        if ($ok && $enabled) {
            $this->info('Configuration SasPay complète. Pensez à tester un paiement sandbox avant le passage en production.');
        }

        return $ok ? self::SUCCESS : self::FAILURE;
    }
}
