<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\PaymentWebhookLog;
use App\Services\Payments\PaymentManager;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Throwable;

/**
 * Réception des webhooks SasPay : POST /webhooks/saspay
 *
 * Sécurité (voir https://docs.saspay.me/api-reference/webhooks) :
 *  1. rejet si X-Webhook-Timestamp s'écarte de plus de 300 secondes ;
 *  2. signature HMAC SHA-256 recalculée sur le corps BRUT reçu, avec
 *     « {timestamp}.{corps} » et le secret de signature du webhook ;
 *  3. comparaison en temps constant (hash_equals) ;
 *  4. traitement idempotent (un paiement payé n'est jamais repayé ni rétrogradé).
 *
 * Les webhooks ne sont jamais authentifiés par session : la route est exclue
 * de la protection CSRF et vérifiée uniquement par signature.
 */
class SasPayWebhookController extends Controller
{
    public function __invoke(Request $request, PaymentManager $payments): JsonResponse
    {
        $rawBody = $request->getContent();
        $signature = strtolower(trim((string) $request->header('X-Webhook-Signature', '')));
        $timestamp = trim((string) $request->header('X-Webhook-Timestamp', ''));
        $eventHeader = trim((string) $request->header('X-Webhook-Event', ''));
        $secret = (string) config('saspay.webhook_secret');
        $ipHash = hash('sha256', (string) $request->ip());

        $baseLog = [
            'provider' => 'saspay',
            'event' => $eventHeader !== '' ? Str::limit($eventHeader, 191, '') : null,
            'signature_valid' => false,
            'ip_hash' => $ipHash,
            'received_at' => now(),
        ];

        if ($secret === '') {
            $this->log(array_merge($baseLog, [
                'outcome' => PaymentWebhookLog::OUTCOME_SECRET_MISSING,
                'message' => 'SASPAY_WEBHOOK_SECRET non configuré : webhook refusé.',
                'processed_at' => now(),
            ]));

            return response()->json(['received' => false, 'message' => 'Webhook non configuré.'], 403);
        }

        $tolerance = (int) config('saspay.webhook_tolerance', 300);

        if (! ctype_digit($timestamp) || abs(time() - (int) $timestamp) > $tolerance) {
            $this->log(array_merge($baseLog, [
                'outcome' => PaymentWebhookLog::OUTCOME_STALE_TIMESTAMP,
                'message' => 'Horodatage absent ou hors tolérance ('.$tolerance.' s).',
                'processed_at' => now(),
            ]));

            return response()->json(['received' => false, 'message' => 'Horodatage hors tolérance.'], 403);
        }

        $expected = hash_hmac('sha256', $timestamp.'.'.$rawBody, $secret);

        if ($signature === '' || ! hash_equals($expected, $signature)) {
            $this->log(array_merge($baseLog, [
                'outcome' => PaymentWebhookLog::OUTCOME_INVALID_SIGNATURE,
                'message' => 'Signature HMAC invalide.',
                'processed_at' => now(),
            ]));

            return response()->json(['received' => false, 'message' => 'Signature invalide.'], 403);
        }

        $payload = json_decode($rawBody, true);

        if (! is_array($payload) || ! isset($payload['event']) || ! is_string($payload['event'])) {
            $this->log(array_merge($baseLog, [
                'signature_valid' => true,
                'outcome' => PaymentWebhookLog::OUTCOME_INVALID_PAYLOAD,
                'message' => 'Corps JSON invalide ou événement absent.',
                'processed_at' => now(),
            ]));

            return response()->json(['received' => false, 'message' => 'Charge utile invalide.'], 400);
        }

        $event = $payload['event'];
        $data = is_array($payload['data'] ?? null) ? $payload['data'] : [];

        $log = $this->log(array_merge($baseLog, [
            'event' => Str::limit($event, 191, ''),
            'transaction_id' => filled($data['id'] ?? null) ? Str::limit((string) $data['id'], 191, '') : null,
            'reference' => filled($data['reference'] ?? null) ? Str::limit((string) $data['reference'], 191, '') : null,
            'signature_valid' => true,
            'outcome' => 'received',
            'payload' => $payload,
        ]));

        try {
            $outcome = $this->process($event, $data, $payments);

            $log->forceFill([
                'outcome' => $outcome,
                'message' => $this->outcomeMessage($outcome),
                'processed_at' => now(),
            ])->save();

            return response()->json(['received' => true], 200);
        } catch (Throwable $e) {
            $log->forceFill([
                'outcome' => PaymentWebhookLog::OUTCOME_ERROR,
                'message' => Str::limit($e->getMessage(), 500),
                'processed_at' => now(),
            ])->save();

            report($e);

            return response()->json(['received' => false, 'message' => 'Erreur de traitement.'], 500);
        }
    }

    /**
     * @param  array<string, mixed>  $data
     */
    protected function process(string $event, array $data, PaymentManager $payments): string
    {
        if (in_array($event, ['webhook.test', 'webhook.ping'], true)) {
            return PaymentWebhookLog::OUTCOME_TEST_RECEIVED;
        }

        $statusFromEvent = match ($event) {
            'transaction.success' => 'SUCCESS',
            'transaction.failed' => 'FAILED',
            'transaction.cancelled' => 'CANCELLED',
            default => null,
        };

        if ($statusFromEvent === null) {
            // transaction.created, settlement.*, wallet_transfer.* : accusé de
            // réception sans traitement (non pertinents pour l'encaissement).
            return PaymentWebhookLog::OUTCOME_IGNORED_EVENT;
        }

        $transactionId = filled($data['id'] ?? null) ? (string) $data['id'] : null;
        $reference = filled($data['reference'] ?? null) ? (string) $data['reference'] : null;

        $payment = null;

        if ($transactionId !== null) {
            $payment = Payment::query()->where('transaction_id', $transactionId)->first();
        }

        if (! $payment && $reference !== null) {
            $payment = Payment::query()
                ->where('transaction_reference', $reference)
                ->where(function ($query) {
                    $query->whereNull('transaction_id')->orWhere('transaction_id', '');
                })
                ->first();
        }

        if (! $payment) {
            // Le webhook d'une session de checkout hébergé ne contient pas
            // l'identifiant de session : si le client n'est pas encore revenu
            // sur le site, le rapprochement se fera au prochain contrôle de
            // statut (page de retour ou commande planifiée). Aucun
            // rapprochement approximatif par montant n'est effectué.
            return PaymentWebhookLog::OUTCOME_UNMATCHED;
        }

        $transaction = $data;
        $transaction['status'] = strtoupper((string) ($data['status'] ?? $statusFromEvent));
        $transaction['transaction_type'] = $transaction['transaction_type']
            ?? $transaction['type']
            ?? 'PAIEMENT';
        $transaction['flow_direction'] = $transaction['flow_direction'] ?? 'INBOUND';

        $result = $payments->applyTransaction($payment, $transaction, 'webhook:'.$event);

        $payment->refresh();
        $payment->forceFill(['last_webhook_at' => now()])->save();

        return match ($result) {
            'already_paid' => PaymentWebhookLog::OUTCOME_ALREADY_PAID,
            'amount_mismatch' => PaymentWebhookLog::OUTCOME_AMOUNT_MISMATCH,
            'ignored_event' => PaymentWebhookLog::OUTCOME_IGNORED_EVENT,
            default => PaymentWebhookLog::OUTCOME_PROCESSED,
        };
    }

    protected function outcomeMessage(string $outcome): string
    {
        return match ($outcome) {
            PaymentWebhookLog::OUTCOME_PROCESSED => 'Événement appliqué au paiement.',
            PaymentWebhookLog::OUTCOME_ALREADY_PAID => 'Paiement déjà confirmé : aucun doublon.',
            PaymentWebhookLog::OUTCOME_AMOUNT_MISMATCH => 'Montant ou devise incohérent : paiement non confirmé.',
            PaymentWebhookLog::OUTCOME_IGNORED_EVENT => 'Événement ignoré.',
            PaymentWebhookLog::OUTCOME_TEST_RECEIVED => 'Événement de test reçu : signature valide.',
            PaymentWebhookLog::OUTCOME_UNMATCHED => 'Aucun paiement local rapproché pour cette transaction.',
            default => '',
        };
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    protected function log(array $attributes): PaymentWebhookLog
    {
        return PaymentWebhookLog::query()->create($attributes);
    }
}
