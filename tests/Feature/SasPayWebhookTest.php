<?php

namespace Tests\Feature;

use App\Models\OrderLead;
use App\Models\Payment;
use App\Models\PaymentWebhookLog;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class SasPayWebhookTest extends TestCase
{
    use RefreshDatabase;

    private const SECRET = 'whsec_test_secret';

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'vdpharma.admin.email' => 'admin@example.test',
            'vdpharma.admin.password' => 'Test-Password-2026!',
            'saspay.enabled' => true,
            'saspay.environment' => 'sandbox',
            'saspay.base_url' => 'https://sandbox-api.saspay.me/api/v1',
            'saspay.api_key' => 'sk_test_fake_key',
            'saspay.webhook_secret' => self::SECRET,
            'saspay.currency' => 'XOF',
            'saspay.country' => 'CI',
            'saspay.webhook_tolerance' => 300,
        ]);

        $this->seed();
    }

    private function makePendingPayment(array $overrides = []): Payment
    {
        $product = Product::query()->where('slug', 'diabliss-500g')->firstOrFail();
        $product->update([
            'price_amount' => 13500,
            'price_status' => Product::PRICE_CONFIRMED,
            'availability_status' => Product::AVAILABILITY_AVAILABLE,
        ]);

        $lead = OrderLead::query()->create([
            'product_id' => $product->id,
            'customer_name' => 'Awa Koné',
            'phone' => '+225 07 00 00 00 00',
            'email' => 'awa@example.com',
            'commune' => 'Cocody',
            'quantity' => 1,
            'source' => 'online_payment',
            'status' => OrderLead::STATUS_NEW,
            'terms_accepted_at' => now(),
        ]);

        return Payment::query()->create(array_merge([
            'order_lead_id' => $lead->id,
            'order_reference' => $lead->reference,
            'provider' => Payment::PROVIDER_SASPAY,
            'environment' => 'sandbox',
            'status' => Payment::STATUS_PENDING,
            'amount' => 13500,
            'currency' => 'XOF',
            'description' => 'Commande '.$lead->reference.' — Diabliss 500 g × 1',
            'customer_name' => 'Awa Koné',
            'customer_email' => 'awa@example.com',
            'customer_phone' => '+225 07 00 00 00 00',
            'country' => 'CI',
            'checkout_session_id' => 'sess-1',
            'checkout_url' => 'https://sandbox-checkout.saspay.me/checkout/abc',
            'transaction_id' => 'tx-1',
            'public_token' => Payment::generatePublicToken(),
            'attempts' => 1,
        ], $overrides));
    }

    private function successPayload(array $dataOverrides = [], string $event = 'transaction.success'): array
    {
        return [
            'event' => $event,
            'data' => array_merge([
                'id' => 'tx-1',
                'reference' => 'TXN-2026-0001',
                'type' => 'PAIEMENT',
                'status' => 'SUCCESS',
                'amount' => '13500.00',
                'fee' => '337.50',
                'charged' => '13837.50',
                'net_amount' => '13500.00',
                'fee_charge_mode' => 'ADD_ON',
                'currency' => 'XOF',
                'country' => 'CI',
                'network' => 'orange_ci',
                'msisdn' => '2250700000000',
            ], $dataOverrides),
        ];
    }

    private function postWebhook(array $payload, ?string $signature = null, ?int $timestamp = null, ?string $secret = null): TestResponse
    {
        $body = json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        $ts = (string) ($timestamp ?? time());
        $sig = $signature ?? hash_hmac('sha256', $ts.'.'.$body, $secret ?? self::SECRET);

        return $this->call('POST', '/webhooks/saspay', [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_ACCEPT' => 'application/json',
            'HTTP_X_WEBHOOK_SIGNATURE' => $sig,
            'HTTP_X_WEBHOOK_TIMESTAMP' => $ts,
            'HTTP_X_WEBHOOK_EVENT' => $payload['event'] ?? '',
        ], $body);
    }

    public function test_valid_success_webhook_marks_payment_paid_once_and_never_confirms_the_order(): void
    {
        $payment = $this->makePendingPayment();
        $lead = $payment->orderLead;

        $this->postWebhook($this->successPayload())->assertOk()->assertJson(['received' => true]);

        $payment->refresh();
        $lead->refresh();

        $this->assertSame(Payment::STATUS_PAID, $payment->status);
        $this->assertNotNull($payment->paid_at);
        $this->assertNotNull($payment->last_webhook_at);
        $this->assertSame('13500.00', $payment->net_amount);
        $this->assertSame('13837.50', $payment->charged_amount);
        $this->assertSame('337.50', $payment->fees_amount);
        $this->assertSame('orange_ci', $payment->network);
        $this->assertSame('2250700000000', $payment->payer_msisdn);
        $this->assertSame('TXN-2026-0001', $payment->transaction_reference);
        $this->assertSame(Payment::STATUS_PAID, $payment->status);

        // La demande reste « Nouvelle » : jamais de confirmation automatique.
        $this->assertSame(OrderLead::STATUS_NEW, $lead->status);

        $log = PaymentWebhookLog::query()->firstOrFail();
        $this->assertTrue($log->signature_valid);
        $this->assertSame('transaction.success', $log->event);
        $this->assertSame('tx-1', $log->transaction_id);
        $this->assertSame(PaymentWebhookLog::OUTCOME_PROCESSED, $log->outcome);
        $this->assertNotNull($log->processed_at);

        $paidAt = $payment->paid_at->toDateTimeString();

        // Deuxième livraison du même événement : idempotent.
        $this->travel(3)->seconds();
        $this->postWebhook($this->successPayload())->assertOk();

        $payment->refresh();
        $this->assertSame(Payment::STATUS_PAID, $payment->status);
        $this->assertSame($paidAt, $payment->paid_at->toDateTimeString());
        $this->assertSame(OrderLead::STATUS_NEW, $lead->fresh()->status);
        $this->assertDatabaseCount('order_leads', 1);
        $this->assertDatabaseCount('payments', 1);

        $this->assertSame(
            [PaymentWebhookLog::OUTCOME_PROCESSED, PaymentWebhookLog::OUTCOME_ALREADY_PAID],
            PaymentWebhookLog::query()->orderBy('id')->pluck('outcome')->all()
        );
    }

    public function test_webhook_accepts_payin_type_returned_by_saspay(): void
    {
        $payment = $this->makePendingPayment();
        $lead = $payment->orderLead;

        // Certaines charges utiles SasPay utilisent « PAYIN » (et non
        // « PAIEMENT ») pour le champ type : elles doivent être acceptées.
        $this->postWebhook($this->successPayload(['type' => 'PAYIN']))
            ->assertOk()
            ->assertJson(['received' => true]);

        $payment->refresh();
        $this->assertSame(Payment::STATUS_PAID, $payment->status);
        $this->assertNotNull($payment->paid_at);
        $this->assertSame('SUCCESS', $payment->transaction_status);
        $this->assertSame('TXN-2026-0001', $payment->transaction_reference);
        $this->assertSame(OrderLead::STATUS_NEW, $lead->fresh()->status);
        $this->assertSame(PaymentWebhookLog::OUTCOME_PROCESSED, PaymentWebhookLog::query()->firstOrFail()->outcome);
    }

    public function test_webhook_with_invalid_signature_is_rejected_and_logged(): void
    {
        $payment = $this->makePendingPayment();

        $this->postWebhook($this->successPayload(), signature: str_repeat('0', 64))
            ->assertForbidden()
            ->assertJson(['received' => false]);

        $this->assertSame(Payment::STATUS_PENDING, $payment->fresh()->status);
        $this->assertNull($payment->fresh()->paid_at);

        $log = PaymentWebhookLog::query()->firstOrFail();
        $this->assertFalse($log->signature_valid);
        $this->assertSame(PaymentWebhookLog::OUTCOME_INVALID_SIGNATURE, $log->outcome);
        $this->assertNull($log->payload);
    }

    public function test_webhook_with_stale_or_missing_timestamp_is_rejected(): void
    {
        $payment = $this->makePendingPayment();
        $payload = $this->successPayload();

        $this->postWebhook($payload, timestamp: time() - 600)->assertForbidden();
        $this->postWebhook($payload, timestamp: time() + 600)->assertForbidden();

        $this->assertSame(Payment::STATUS_PENDING, $payment->fresh()->status);
        $this->assertSame(
            [PaymentWebhookLog::OUTCOME_STALE_TIMESTAMP, PaymentWebhookLog::OUTCOME_STALE_TIMESTAMP],
            PaymentWebhookLog::query()->orderBy('id')->pluck('outcome')->all()
        );

        // Horodatage absent.
        $body = json_encode($payload);
        $response = $this->call('POST', '/webhooks/saspay', [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_X_WEBHOOK_SIGNATURE' => hash_hmac('sha256', '.'.$body, self::SECRET),
        ], $body);

        $response->assertForbidden();
        $this->assertSame(3, PaymentWebhookLog::query()->where('outcome', PaymentWebhookLog::OUTCOME_STALE_TIMESTAMP)->count());
    }

    public function test_webhook_is_rejected_when_signing_secret_is_not_configured(): void
    {
        config(['saspay.webhook_secret' => null]);
        $payment = $this->makePendingPayment();

        $this->postWebhook($this->successPayload())->assertForbidden();

        $this->assertSame(Payment::STATUS_PENDING, $payment->fresh()->status);
        $log = PaymentWebhookLog::query()->firstOrFail();
        $this->assertSame(PaymentWebhookLog::OUTCOME_SECRET_MISSING, $log->outcome);
        $this->assertFalse($log->signature_valid);
    }

    public function test_signed_invalid_payload_is_rejected(): void
    {
        $payment = $this->makePendingPayment();
        $body = 'ceci n’est pas du json';
        $ts = (string) time();

        $response = $this->call('POST', '/webhooks/saspay', [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_X_WEBHOOK_SIGNATURE' => hash_hmac('sha256', $ts.'.'.$body, self::SECRET),
            'HTTP_X_WEBHOOK_TIMESTAMP' => $ts,
            'HTTP_X_WEBHOOK_EVENT' => 'transaction.success',
        ], $body);

        $response->assertStatus(400);
        $this->assertSame(Payment::STATUS_PENDING, $payment->fresh()->status);
        $this->assertSame(
            PaymentWebhookLog::OUTCOME_INVALID_PAYLOAD,
            PaymentWebhookLog::query()->firstOrFail()->outcome
        );
    }

    public function test_failed_webhook_marks_payment_failed_without_confirming_the_order(): void
    {
        $payment = $this->makePendingPayment();
        $lead = $payment->orderLead;

        $payload = $this->successPayload([
            'status' => 'FAILED',
            'net_amount' => '0.00',
        ], 'transaction.failed');

        $this->postWebhook($payload)->assertOk();

        $payment->refresh();
        $this->assertSame(Payment::STATUS_FAILED, $payment->status);
        $this->assertNotNull($payment->failed_at);
        $this->assertNull($payment->paid_at);
        $this->assertSame('FAILED', $payment->transaction_status);
        $this->assertSame(OrderLead::STATUS_NEW, $lead->fresh()->status);
        $this->assertSame(PaymentWebhookLog::OUTCOME_PROCESSED, PaymentWebhookLog::query()->firstOrFail()->outcome);
    }

    public function test_webhook_with_mismatched_amount_or_currency_never_marks_payment_paid(): void
    {
        $payment = $this->makePendingPayment();

        $this->postWebhook($this->successPayload(['amount' => '100.00']))->assertOk();

        $payment->refresh();
        $this->assertSame(Payment::STATUS_PENDING, $payment->status);
        $this->assertNull($payment->paid_at);
        $this->assertStringContainsString('Montant ou devise incohérent', (string) $payment->last_error);
        $this->assertSame(PaymentWebhookLog::OUTCOME_AMOUNT_MISMATCH, PaymentWebhookLog::query()->firstOrFail()->outcome);

        // Mauvaise devise.
        $this->postWebhook($this->successPayload(['currency' => 'EUR']))->assertOk();
        $this->assertSame(Payment::STATUS_PENDING, $payment->fresh()->status);
        $this->assertSame(2, PaymentWebhookLog::query()->where('outcome', PaymentWebhookLog::OUTCOME_AMOUNT_MISMATCH)->count());
    }

    public function test_webhook_ignores_outbound_or_non_payment_transactions(): void
    {
        $payment = $this->makePendingPayment();

        $this->postWebhook($this->successPayload(['type' => 'RETRAIT', 'flow_direction' => 'OUTBOUND']))->assertOk();

        $payment->refresh();
        $this->assertSame(Payment::STATUS_PENDING, $payment->status);
        $this->assertNull($payment->paid_at);
        $this->assertStringContainsString('Type de transaction inattendu', (string) $payment->last_error);
        $this->assertSame(PaymentWebhookLog::OUTCOME_IGNORED_EVENT, PaymentWebhookLog::query()->firstOrFail()->outcome);
    }

    public function test_webhook_for_unknown_transaction_is_acknowledged_and_logged_without_touching_payments(): void
    {
        $payment = $this->makePendingPayment();

        $this->postWebhook($this->successPayload(['id' => 'tx-inconnue', 'reference' => 'TXN-INCONNUE']))
            ->assertOk();

        $this->assertSame(Payment::STATUS_PENDING, $payment->fresh()->status);
        $log = PaymentWebhookLog::query()->firstOrFail();
        $this->assertSame(PaymentWebhookLog::OUTCOME_UNMATCHED, $log->outcome);
        $this->assertSame('tx-inconnue', $log->transaction_id);
        $this->assertTrue($log->signature_valid);
    }

    public function test_webhook_can_match_by_transaction_reference_when_transaction_id_is_not_known_yet(): void
    {
        $payment = $this->makePendingPayment([
            'transaction_id' => null,
            'transaction_reference' => 'TXN-REF-9',
        ]);

        $this->postWebhook($this->successPayload(['id' => 'tx-decouverte', 'reference' => 'TXN-REF-9']))
            ->assertOk();

        $payment->refresh();
        $this->assertSame(Payment::STATUS_PAID, $payment->status);
        $this->assertSame('tx-decouverte', $payment->transaction_id);
        $this->assertSame('TXN-REF-9', $payment->transaction_reference);
    }

    public function test_test_event_and_other_events_are_acknowledged_without_processing(): void
    {
        $payment = $this->makePendingPayment();

        $this->postWebhook(['event' => 'webhook.test', 'data' => ['message' => 'test']])->assertOk();
        $this->postWebhook(['event' => 'webhook.ping', 'data' => []])->assertOk();
        $this->postWebhook(['event' => 'settlement.success', 'data' => ['id' => 'stl-1', 'status' => 'SUCCESS']])->assertOk();
        $this->postWebhook(['event' => 'transaction.created', 'data' => ['id' => 'tx-1', 'status' => 'PENDING']])->assertOk();

        $this->assertSame(Payment::STATUS_PENDING, $payment->fresh()->status);
        $this->assertSame(
            [
                PaymentWebhookLog::OUTCOME_TEST_RECEIVED,
                PaymentWebhookLog::OUTCOME_TEST_RECEIVED,
                PaymentWebhookLog::OUTCOME_IGNORED_EVENT,
                PaymentWebhookLog::OUTCOME_IGNORED_EVENT,
            ],
            PaymentWebhookLog::query()->orderBy('id')->pluck('outcome')->all()
        );
    }

    public function test_webhook_route_is_not_blocked_by_csrf(): void
    {
        $this->makePendingPayment();

        // Sans jeton CSRF ni session : la requête signée doit être acceptée.
        $this->postWebhook($this->successPayload())->assertOk();
    }
}
