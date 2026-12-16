<?php

namespace App\Services\SasPay;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Throwable;

/**
 * Client HTTP de l'API SasPay (https://docs.saspay.me/).
 *
 * - Toutes les requêtes partent du serveur : la clé secrète n'est jamais
 *   exposée au navigateur.
 * - Les montants sont transmis en chaînes décimales ("2500.00").
 * - Les réponses sont vérifiées : succès = enveloppe { success, data, code }.
 */
class SasPayClient
{
    public function isConfigured(): bool
    {
        return filled(config('saspay.api_key'));
    }

    public function environment(): string
    {
        return (string) config('saspay.environment', 'sandbox');
    }

    public function isLive(): bool
    {
        return $this->environment() === 'live';
    }

    public function baseUrl(): string
    {
        return rtrim((string) config('saspay.base_url'), '/');
    }

    /**
     * Indique si la clé configurée correspond à l'environnement ciblé.
     * Le préfixe n'est qu'une étiquette côté SasPay : on s'en sert seulement
     * pour alerter en cas d'incohérence (voir `php artisan saspay:check`).
     */
    public function keyMatchesEnvironment(): bool
    {
        $key = (string) config('saspay.api_key');

        if ($key === '') {
            return false;
        }

        return $this->isLive()
            ? str_starts_with($key, 'sk_live_')
            : str_starts_with($key, 'sk_test_');
    }

    /**
     * POST /checkout-sessions/ — crée une session de paiement hébergée.
     * (Idempotency-Key non pris en charge sur cet endpoint par SasPay.)
     *
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    public function createCheckoutSession(array $payload): array
    {
        return $this->request('POST', '/checkout-sessions/', $payload);
    }

    /**
     * GET /checkout-sessions/{id}/status/ — statut réel de la session.
     *
     * @return array<string, mixed>
     */
    public function checkoutSessionStatus(string $checkoutSessionId): array
    {
        return $this->request('GET', '/checkout-sessions/'.rawurlencode($checkoutSessionId).'/status/');
    }

    /**
     * POST /checkout-sessions/{id}/cancel/ — annule une session encore PENDING.
     *
     * @return array<string, mixed>
     */
    public function cancelCheckoutSession(string $checkoutSessionId): array
    {
        return $this->request('POST', '/checkout-sessions/'.rawurlencode($checkoutSessionId).'/cancel/');
    }

    /**
     * GET /payments/{payment_id}/verify/ — revérifie l'état réel du paiement.
     *
     * @return array<string, mixed>
     */
    public function verifyPayment(string $paymentId): array
    {
        return $this->request('GET', '/payments/'.rawurlencode($paymentId).'/verify/');
    }

    /**
     * GET /pricing/my-rates/ — tarifs, disponibilités et OTP par réseau.
     *
     * @return array<int, array<string, mixed>>
     */
    public function myRates(): array
    {
        $data = $this->request('GET', '/pricing/my-rates/');

        return array_is_list($data) ? $data : ($data['results'] ?? []);
    }

    /**
     * GET /countries/ — référentiel public des pays (sans authentification).
     *
     * @return array<int|string, mixed>
     */
    public function countries(): array
    {
        return $this->request('GET', '/countries/', authenticated: false);
    }

    /**
     * @param  array<string, mixed>|null  $payload
     * @return array<string, mixed>
     *
     * @throws SasPayException
     */
    protected function request(string $method, string $path, ?array $payload = null, bool $authenticated = true): array
    {
        if ($authenticated && ! $this->isConfigured()) {
            throw new SasPayException('Clé API SasPay non configurée.', 0, 'missing_api_key');
        }

        try {
            $response = $this->pendingRequest($authenticated)->send(
                $method,
                $path,
                $payload === null ? [] : ['json' => $payload]
            );
        } catch (ConnectionException $e) {
            throw new SasPayException(
                'Impossible de joindre l’API SasPay : '.$e->getMessage(),
                0,
                'connection_error'
            );
        } catch (Throwable $e) {
            throw new SasPayException(
                'Erreur inattendue lors de l’appel SasPay : '.$e->getMessage(),
                0,
                'unexpected_error'
            );
        }

        return $this->parseResponse($response);
    }

    protected function pendingRequest(bool $authenticated): PendingRequest
    {
        $request = Http::baseUrl($this->baseUrl())
            ->acceptJson()
            ->asJson()
            ->timeout(max(1, (int) config('saspay.timeout', 20)));

        if ($authenticated) {
            $request = $request->withToken((string) config('saspay.api_key'));
        }

        return $request;
    }

    /**
     * @return array<string, mixed>
     *
     * @throws SasPayException
     */
    protected function parseResponse(Response $response): array
    {
        $json = $response->json();

        if (! $response->successful()) {
            [$code, $message, $errors] = $this->extractError($json, $response);

            throw new SasPayException($message, $response->status(), $code, $errors);
        }

        if (! is_array($json)) {
            throw new SasPayException('Réponse SasPay illisible (JSON attendu).', $response->status(), 'invalid_response');
        }

        // Enveloppe documentée : { success, data, code }. On tolère aussi une
        // réponse directe (exemples OpenAPI) pour rester robuste.
        if (array_key_exists('success', $json) && $json['success'] === false) {
            [$code, $message, $errors] = $this->extractError($json, $response);

            throw new SasPayException($message, $response->status(), $code, $errors);
        }

        $data = $json['data'] ?? $json;

        return is_array($data) ? $data : [];
    }

    /**
     * @return array{0: string, 1: string, 2: array<string, mixed>}
     */
    protected function extractError(mixed $json, Response $response): array
    {
        $errors = [];
        $code = 'http_'.$response->status();
        $message = 'Erreur SasPay (HTTP '.$response->status().').';

        if (is_array($json)) {
            $error = $json['error'] ?? null;

            if (is_array($error)) {
                // Erreur métier : { message, code }
                if (isset($error['message']) && is_string($error['message'])) {
                    $message = $error['message'];
                }
                if (isset($error['code']) && is_string($error['code'])) {
                    $code = $error['code'];
                }
                // Erreur de validation : { champ: [messages] }
                foreach ($error as $field => $messages) {
                    if (! in_array($field, ['message', 'code'], true) && is_array($messages)) {
                        $errors[$field] = $messages;
                    }
                }
            } elseif (isset($json['message']) && is_string($json['message'])) {
                $message = $json['message'];
                if (isset($json['code']) && is_string($json['code'])) {
                    $code = $json['code'];
                }
            } else {
                // Erreur de validation sans enveloppe « error » : { champ: [messages] }
                foreach ($json as $field => $messages) {
                    if (is_array($messages)) {
                        $errors[$field] = $messages;
                    }
                }
                if ($errors !== []) {
                    $code = 'validation_error';
                    $message = 'Erreur de validation SasPay : '.json_encode($errors, JSON_UNESCAPED_UNICODE);
                }
            }
        }

        return [$code, $message, $errors];
    }
}
