<?php

namespace App\Services\Payments;

use App\Models\OrderLead;
use App\Models\Page;
use App\Models\Payment;
use App\Models\Product;
use App\Models\SiteSetting;
use App\Services\SasPay\SasPayClient;
use App\Services\SasPay\SasPayException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

/**
 * Orchestration du paiement en ligne SasPay.
 *
 * Règles de sécurité appliquées :
 *  - le montant est toujours calculé côté serveur (prix du produit × quantité) ;
 *  - un paiement n'est marqué « payé » que sur confirmation vérifiée
 *    (statut de session + vérification de la transaction, ou webhook signé) ;
 *  - un paiement confirmé ne change JAMAIS le statut de la demande de commande :
 *    la commande reste « Nouvelle » tant qu'un conseiller ne l'a pas traitée ;
 *  - aucune régression d'état : un paiement payé n'est jamais rétrogradé.
 */
class PaymentManager
{
    public function __construct(private readonly SasPayClient $client) {}

    public function client(): SasPayClient
    {
        return $this->client;
    }

    /**
     * Le paiement en ligne est proposé uniquement lorsque le marchand est
     * configuré, que le prix est confirmé, que le produit est disponible et
     * que les CGV sont publiées.
     */
    public function onlinePaymentAvailableFor(Product $product): bool
    {
        if (! config('saspay.enabled') || ! $this->client->isConfigured()) {
            return false;
        }

        if (! $product->is_published) {
            return false;
        }

        if ($product->price_status !== Product::PRICE_CONFIRMED || (int) $product->price_amount <= 0) {
            return false;
        }

        if ($product->availability_status === Product::AVAILABILITY_OUT) {
            return false;
        }

        if (strtoupper((string) $product->currency) !== strtoupper((string) config('saspay.currency', 'XOF'))) {
            return false;
        }

        return $this->termsPublished();
    }

    public function termsPublished(): bool
    {
        return Page::query()
            ->where('slug', 'conditions-generales-vente')
            ->where('is_published', true)
            ->exists();
    }

    public function amountFor(Product $product, int $quantity): int
    {
        return (int) $product->price_amount * max(1, $quantity);
    }

    /**
     * SasPay attend des chaînes décimales (« 13500.00 »), jamais des flottants.
     */
    public function formatAmount(int $amount): string
    {
        return number_format($amount, 2, '.', '');
    }

    /**
     * SasPay attend un numéro sans espaces ni séparateurs (format local ou
     * international avec « + »). On conserve le « + » initial s'il est présent.
     */
    protected function normalizePhone(?string $phone): ?string
    {
        $raw = trim((string) $phone);
        $digits = preg_replace('/\D+/', '', $raw);

        if ($digits === null || $digits === '') {
            return null;
        }

        return str_starts_with($raw, '+') ? '+'.$digits : $digits;
    }

    public function returnUrl(Payment $payment): string
    {
        $base = rtrim((string) (config('app.url') ?: url('/')), '/');
        $path = route('payments.return', [
            'reference' => $payment->order_reference,
            'token' => $payment->public_token,
        ], false);

        return $base.$path;
    }

    /**
     * Crée (ou recrée) la session de checkout hébergé SasPay pour une demande.
     * En cas d'échec API, le paiement passe en « init_failed » et la demande
     * de commande est conservée (aucune exception remontée au client).
     */
    public function initiate(OrderLead $lead, Product $product, int $quantity): Payment
    {
        $amount = $this->amountFor($product, $quantity);

        $payment = Payment::query()->firstOrNew(['order_lead_id' => $lead->id]);

        if ($payment->exists && $payment->isPaid()) {
            return $payment;
        }

        $payment->fill([
            'order_reference' => $lead->reference,
            'provider' => Payment::PROVIDER_SASPAY,
            'environment' => $this->client->environment(),
            'status' => Payment::STATUS_PENDING,
            'amount' => $amount,
            'currency' => strtoupper((string) $product->currency),
            'description' => Str::limit('Commande '.$lead->reference.' — '.$product->name.' × '.$quantity, 250, ''),
            'customer_name' => $lead->customer_name,
            'customer_email' => $lead->email,
            'customer_phone' => $this->normalizePhone($lead->phone),
            'country' => strtoupper((string) config('saspay.country', 'CI')),
            'checkout_session_id' => null,
            'checkout_url' => null,
            'checkout_slug' => null,
            'provider_status' => null,
            'transaction_id' => null,
            'transaction_reference' => null,
            'transaction_status' => null,
            'network' => null,
            'payer_msisdn' => null,
            'net_amount' => null,
            'charged_amount' => null,
            'fees_amount' => null,
            'attempts' => (int) ($payment->attempts ?? 0) + 1,
            'last_error' => null,
            'failed_at' => null,
            'paid_at' => null,
            'public_token' => $payment->public_token ?: Payment::generatePublicToken(),
        ]);

        $payment->save();

        $payload = [
            'amount' => $this->formatAmount($amount),
            'currency' => $payment->currency,
            'country' => $payment->country,
            'description' => $payment->description,
            'customer_email' => $payment->customer_email,
            'customer_name' => $payment->customer_name,
            'customer_phone' => $payment->customer_phone,
            'return_url' => $this->returnUrl($payment),
            'metadata' => [
                'order_reference' => $lead->reference,
                'payment_id' => $payment->id,
            ],
        ];

        if ($mode = config('saspay.fee_charge_mode')) {
            $payload['fee_charge_mode'] = $mode;
        }

        try {
            $data = $this->client->createCheckoutSession($payload);

            $sessionId = is_string($data['id'] ?? null) ? trim($data['id']) : '';
            $checkoutUrl = is_string($data['checkout_url'] ?? null) ? trim($data['checkout_url']) : '';

            // Seule une URL https est acceptée pour la redirection client.
            if ($sessionId === '' || ! str_starts_with($checkoutUrl, 'https://')) {
                throw new SasPayException(
                    'Réponse SasPay incomplète : identifiant de session ou URL de paiement hébergée manquante.',
                    0,
                    'invalid_checkout_response'
                );
            }

            $payment->forceFill([
                'status' => Payment::STATUS_PENDING,
                'checkout_session_id' => $sessionId,
                'checkout_url' => $checkoutUrl,
                'checkout_slug' => is_string($data['slug'] ?? null) ? $data['slug'] : null,
                'provider_status' => is_string($data['status'] ?? null) ? $data['status'] : 'PENDING',
                'last_error' => null,
            ])->save();
        } catch (SasPayException $e) {
            Log::warning('SasPay : initiation du paiement impossible', [
                'payment_id' => $payment->id,
                'order_reference' => $lead->reference,
                'http_status' => $e->status,
                'error_code' => $e->errorCode,
                'message' => $e->getMessage(),
            ]);

            $payment->forceFill([
                'status' => Payment::STATUS_INIT_FAILED,
                'provider_status' => null,
                'last_error' => Str::limit($e->getMessage(), 500),
                'failed_at' => now(),
            ])->save();
        }

        return $payment->refresh();
    }

    /**
     * Interroge SasPay pour connaître l'état réel du paiement et met à jour la
     * base. Utilisé à la page de retour et par la commande planifiée.
     */
    public function refresh(Payment $payment): Payment
    {
        $payment->refresh();

        if ($payment->isPaid()) {
            return $payment;
        }

        if (blank($payment->checkout_session_id) && blank($payment->transaction_id)) {
            return $payment;
        }

        try {
            if (filled($payment->checkout_session_id)) {
                $status = $this->client->checkoutSessionStatus($payment->checkout_session_id);
                $this->applyCheckoutStatus($payment, $status);
            }

            $payment->refresh();

            if ($payment->isPending() && filled($payment->transaction_id)) {
                $transaction = $this->client->verifyPayment($payment->transaction_id);
                $this->applyTransaction($payment, $transaction, 'verify');
            }
        } catch (SasPayException $e) {
            Log::warning('SasPay : vérification du paiement impossible', [
                'payment_id' => $payment->id,
                'order_reference' => $payment->order_reference,
                'http_status' => $e->status,
                'error_code' => $e->errorCode,
                'message' => $e->getMessage(),
            ]);

            $payment->forceFill([
                'last_verified_at' => now(),
                'last_error' => Str::limit($e->getMessage(), 500),
            ])->save();
        }

        $payment->forceFill(['last_verified_at' => now()])->save();

        return $payment->refresh();
    }

    /**
     * Applique la réponse de GET /checkout-sessions/{id}/status/.
     *
     * @param  array<string, mixed>  $status
     */
    protected function applyCheckoutStatus(Payment $payment, array $status): void
    {
        $sessionStatus = strtoupper((string) ($status['status'] ?? ''));
        $transactionStatus = strtoupper((string) ($status['transaction_status'] ?? ''));

        $updates = [];
        if ($sessionStatus !== '') {
            $updates['provider_status'] = $sessionStatus;
        }
        if (filled($status['transaction_id'] ?? null)) {
            $updates['transaction_id'] = (string) $status['transaction_id'];
        }
        if (filled($status['transaction_reference'] ?? null)) {
            $updates['transaction_reference'] = (string) $status['transaction_reference'];
        }
        if ($transactionStatus !== '') {
            $updates['transaction_status'] = $transactionStatus;
        }

        if ($updates !== []) {
            $payment->forceFill($updates)->save();
        }

        if ($payment->isPaid()) {
            return;
        }

        if ($sessionStatus === 'PAID') {
            if ($transactionStatus === 'SUCCESS') {
                $this->markPaid($payment, 'checkout_status');
            } elseif ($transactionStatus === 'FAILED') {
                $this->markFailed($payment, 'checkout_status');
            } elseif ($transactionStatus === 'CANCELLED') {
                $this->markCancelled($payment, 'checkout_status');
            }
            // Si transaction_status est absent ou encore PENDING, refresh()
            // interroge GET /payments/{transaction_id}/verify/ dès que
            // l'identifiant de transaction est connu.
        } elseif ($sessionStatus === 'CANCELLED') {
            $this->markCancelled($payment, 'checkout_status');
        } elseif ($sessionStatus === 'EXPIRED') {
            $this->markExpired($payment, 'checkout_status');
        }
    }

    /**
     * Applique une transaction SasPay (réponse de /verify/ ou webhook signé).
     *
     * @param  array<string, mixed>  $transaction
     * @return string Résultat normalisé (processed, already_paid, amount_mismatch, ignored_event)
     */
    public function applyTransaction(Payment $payment, array $transaction, string $source = 'verify'): string
    {
        $status = strtoupper((string) ($transaction['status'] ?? ''));
        $transactionId = $transaction['id'] ?? null;

        $updates = [];

        if (filled($transactionId)) {
            $updates['transaction_id'] = (string) $transactionId;
        }
        if (filled($transaction['reference'] ?? null)) {
            $updates['transaction_reference'] = (string) $transaction['reference'];
        }
        if ($status !== '') {
            $updates['transaction_status'] = $status;
        }
        if (filled($transaction['network'] ?? null)) {
            $updates['network'] = Str::limit((string) $transaction['network'], 40, '');
        }
        if (filled($transaction['msisdn'] ?? null)) {
            $updates['payer_msisdn'] = Str::limit((string) $transaction['msisdn'], 40, '');
        }
        if (is_numeric($transaction['net_amount'] ?? null)) {
            $updates['net_amount'] = $transaction['net_amount'];
        }
        $charged = $transaction['charged'] ?? $transaction['debited_amount'] ?? null;
        if (is_numeric($charged)) {
            $updates['charged_amount'] = $charged;
        }
        $fee = $transaction['fee'] ?? $transaction['client_fee'] ?? null;
        if (is_numeric($fee)) {
            $updates['fees_amount'] = $fee;
        }

        if ($updates !== []) {
            $payment->forceFill($updates)->save();
        }

        $payment->refresh();

        if ($payment->isPaid()) {
            return 'already_paid';
        }

        // Un paiement entrant de type PAIEMENT uniquement.
        $type = strtoupper((string) ($transaction['transaction_type'] ?? $transaction['type'] ?? ''));
        $flow = strtoupper((string) ($transaction['flow_direction'] ?? ''));

        if (($flow !== '' && $flow !== 'INBOUND') || ($type !== '' && ! in_array($type, ['PAIEMENT', 'PAYMENT'], true))) {
            $payment->forceFill([
                'last_error' => 'Type de transaction inattendu : '.($type ?: $flow),
            ])->save();

            return 'ignored_event';
        }

        if ($status === 'SUCCESS') {
            $currency = strtoupper((string) ($transaction['currency'] ?? $payment->currency));
            $requested = $transaction['requested_amount'] ?? $transaction['amount'] ?? null;

            $amountMatches = $requested === null
                || abs((float) $requested - (float) $payment->amount) < 0.005;
            $currencyMatches = $currency === strtoupper((string) $payment->currency);

            if (! $amountMatches || ! $currencyMatches) {
                $message = 'Montant ou devise incohérent : attendu '.$payment->amount.' '.$payment->currency
                    .', reçu '.($requested ?? '?').' '.$currency.'.';

                $payment->forceFill(['last_error' => $message])->save();

                Log::critical('SasPay : montant ou devise incohérent, paiement NON marqué payé.', [
                    'payment_id' => $payment->id,
                    'order_reference' => $payment->order_reference,
                    'expected' => $payment->amount.' '.$payment->currency,
                    'received' => $requested.' '.$currency,
                    'source' => $source,
                ]);

                return 'amount_mismatch';
            }

            $this->markPaid($payment, $source);

            return 'processed';
        }

        if ($status === 'FAILED') {
            $this->markFailed($payment, $source);

            return 'processed';
        }

        if ($status === 'CANCELLED') {
            $this->markCancelled($payment, $source);

            return 'processed';
        }

        return 'processed';
    }

    protected function markPaid(Payment $payment, string $source): void
    {
        $firstTransition = false;

        DB::transaction(function () use ($payment, &$firstTransition) {
            $fresh = Payment::query()->lockForUpdate()->find($payment->id);

            if (! $fresh) {
                return;
            }

            if ($fresh->status !== Payment::STATUS_PAID) {
                // Le statut de la demande de commande (order_leads.status)
                // n'est volontairement PAS modifié ici : la commande reste à
                // confirmer par un conseiller.
                $fresh->forceFill([
                    'status' => Payment::STATUS_PAID,
                    'paid_at' => $fresh->paid_at ?? now(),
                    'last_error' => null,
                ])->save();

                $firstTransition = true;
            }
        });

        $payment->refresh();

        if ($firstTransition) {
            Log::info('SasPay : paiement confirmé', [
                'payment_id' => $payment->id,
                'order_reference' => $payment->order_reference,
                'amount' => $payment->amount,
                'currency' => $payment->currency,
                'source' => $source,
            ]);

            $this->notifyPaid($payment);
        }
    }

    protected function markFailed(Payment $payment, string $source): void
    {
        $fresh = Payment::query()->find($payment->id);

        if (! $fresh || $fresh->status !== Payment::STATUS_PENDING) {
            return;
        }

        $fresh->forceFill([
            'status' => Payment::STATUS_FAILED,
            'failed_at' => $fresh->failed_at ?? now(),
        ])->save();

        Log::info('SasPay : paiement échoué', [
            'payment_id' => $fresh->id,
            'order_reference' => $fresh->order_reference,
            'source' => $source,
        ]);

        $payment->refresh();
    }

    protected function markCancelled(Payment $payment, string $source): void
    {
        $fresh = Payment::query()->find($payment->id);

        if (! $fresh || $fresh->status !== Payment::STATUS_PENDING) {
            return;
        }

        $fresh->forceFill([
            'status' => Payment::STATUS_CANCELLED,
            'failed_at' => $fresh->failed_at ?? now(),
        ])->save();

        $payment->refresh();
    }

    protected function markExpired(Payment $payment, string $source): void
    {
        $fresh = Payment::query()->find($payment->id);

        if (! $fresh || $fresh->status !== Payment::STATUS_PENDING) {
            return;
        }

        $fresh->forceFill([
            'status' => Payment::STATUS_EXPIRED,
            'failed_at' => $fresh->failed_at ?? now(),
        ])->save();

        $payment->refresh();
    }

    protected function notifyPaid(Payment $payment): void
    {
        try {
            $recipient = SiteSetting::get('admin_notification_email', config('vdpharma.company.email'));

            $body = 'Paiement en ligne confirmé par SasPay ('.$payment->environment_label.")\n\n"
                ."Référence commande : {$payment->order_reference}\n"
                ."Montant : {$payment->formatted_amount}\n"
                .'Libellé : '.($payment->description ?: '—')."\n"
                .'Client : '.($payment->customer_name ?: '—')."\n"
                .'Téléphone : '.($payment->customer_phone ?: '—')."\n"
                .'E-mail : '.($payment->customer_email ?: '—')."\n"
                .'Transaction SasPay : '.($payment->transaction_id ?: '—')."\n"
                .'Référence transaction : '.($payment->transaction_reference ?: '—')."\n"
                .'Réseau : '.($payment->network ?: '—')."\n"
                .'Montant net : '.($payment->net_amount ?? '—').' '.$payment->currency."\n\n"
                .'La demande de commande reste au statut « Nouvelle » : un conseiller doit la confirmer (livraison) avant expédition.';

            Mail::raw($body, fn ($message) => $message
                ->to($recipient)
                ->subject('[VD Pharma] Paiement confirmé — commande '.$payment->order_reference)
            );
        } catch (\Throwable $e) {
            Log::warning('Notification e-mail de paiement impossible : '.$e->getMessage());
        }
    }
}
