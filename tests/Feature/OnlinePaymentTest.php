<?php

namespace Tests\Feature;

use App\Models\OrderLead;
use App\Models\Page;
use App\Models\Payment;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request as ClientRequest;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class OnlinePaymentTest extends TestCase
{
    use RefreshDatabase;

    private const BASE = 'https://sandbox-api.saspay.me/api/v1';

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'vdpharma.admin.email' => 'admin@example.test',
            'vdpharma.admin.password' => 'Test-Password-2026!',
            'saspay.enabled' => true,
            'saspay.environment' => 'sandbox',
            'saspay.base_url' => self::BASE,
            'saspay.api_key' => 'sk_test_fake_key',
            'saspay.webhook_secret' => 'whsec_test_secret',
            'saspay.currency' => 'XOF',
            'saspay.country' => 'CI',
            'saspay.timeout' => 5,
            'saspay.fee_charge_mode' => null,
        ]);

        $this->seed();
    }

    private function product(string $slug = 'diabliss-500g'): Product
    {
        return Product::query()->where('slug', $slug)->firstOrFail();
    }

    private function enableOnlinePayment(string $slug = 'diabliss-500g', int $price = 13500): Product
    {
        $product = $this->product($slug);
        $product->update([
            'price_amount' => $price,
            'price_status' => Product::PRICE_CONFIRMED,
            'availability_status' => Product::AVAILABILITY_AVAILABLE,
        ]);

        Page::query()->where('slug', 'conditions-generales-vente')->update(['is_published' => true]);

        return $product->refresh();
    }

    private function onlinePayload(Product $product, array $overrides = []): array
    {
        return array_merge([
            'product_id' => $product->id,
            'customer_name' => 'Awa Koné',
            'phone' => '+225 07 00 00 00 00',
            'email' => 'awa@example.com',
            'commune' => 'Cocody',
            'quantity' => 2,
            'message' => 'Livraison en soirée.',
            'payment_method' => 'online',
            'consent' => '1',
            'terms' => '1',
            'website' => '',
        ], $overrides);
    }

    private function checkoutResponse(string $sessionId = 'sess-123', string $url = 'https://sandbox-checkout.saspay.me/checkout/abc'): array
    {
        return [
            'success' => true,
            'data' => [
                'id' => $sessionId,
                'slug' => 'slug-abc',
                'checkout_url' => $url,
                'status' => 'PENDING',
            ],
            'code' => 201,
        ];
    }

    public function test_online_payment_is_hidden_and_rejected_when_saspay_is_disabled(): void
    {
        config(['saspay.enabled' => false]);
        Http::fake();
        $product = $this->enableOnlinePayment();

        $this->get('/produits/diabliss-500g')
            ->assertOk()
            ->assertDontSee('Payer en ligne')
            ->assertDontSee('data-pay-total', false)
            ->assertDontSee('Envoyer la demande')
            ->assertDontSee('Commander sur WhatsApp')
            ->assertSee('Le paiement en ligne n’est pas disponible pour ce format pour le moment.');

        $this->from('/produits/diabliss-500g')
            ->post('/commandes', $this->onlinePayload($product))
            ->assertRedirect('/produits/diabliss-500g')
            ->assertSessionHasErrors('payment_method');

        $this->assertDatabaseCount('order_leads', 0);
        $this->assertDatabaseCount('payments', 0);
        Http::assertNothingSent();
    }

    public function test_online_payment_is_hidden_when_price_pending_terms_unpublished_or_out_of_stock(): void
    {
        Http::fake();
        $product = $this->product();
        Page::query()->where('slug', 'conditions-generales-vente')->update(['is_published' => true]);

        // 1. Prix encore à confirmer.
        $this->get('/produits/diabliss-500g')->assertOk()->assertDontSee('Payer en ligne');
        $this->post('/commandes', $this->onlinePayload($product))->assertSessionHasErrors('payment_method');

        // 2. Prix confirmé mais CGV non publiées.
        $product->update([
            'price_amount' => 13500,
            'price_status' => Product::PRICE_CONFIRMED,
            'availability_status' => Product::AVAILABILITY_AVAILABLE,
        ]);
        Page::query()->where('slug', 'conditions-generales-vente')->update(['is_published' => false]);

        $this->get('/produits/diabliss-500g')->assertOk()->assertDontSee('Payer en ligne');
        $this->post('/commandes', $this->onlinePayload($product))->assertSessionHasErrors('payment_method');

        // 3. CGV publiées mais produit en rupture.
        Page::query()->where('slug', 'conditions-generales-vente')->update(['is_published' => true]);
        $product->update(['availability_status' => Product::AVAILABILITY_OUT]);

        $this->get('/produits/diabliss-500g')->assertOk()->assertDontSee('Payer en ligne');
        $this->post('/commandes', $this->onlinePayload($product))->assertSessionHasErrors('payment_method');

        $this->assertDatabaseCount('order_leads', 0);
        $this->assertDatabaseCount('payments', 0);
        Http::assertNothingSent();
    }

    public function test_product_page_shows_online_payment_and_server_side_total_when_conditions_are_met(): void
    {
        $this->enableOnlinePayment();

        $response = $this->get('/produits/diabliss-500g?quantity=2');

        $response->assertOk();
        $response->assertSee('Payer en ligne');
        $response->assertSee('Paiement en ligne avec SasPay');
        $response->assertSee('27 000 XOF');
        $response->assertSee('name="payment_method" value="online"', false);
        $response->assertSee('data-pay-total', false);
        $response->assertSee(route('legal.terms'), false);
        $response->assertDontSee('Envoyer la demande');
        $response->assertDontSee('Commander sur WhatsApp');
        $response->assertDontSee('name="payment_method" value="request"', false);
        $response->assertDontSee('data-wa-link', false);

        $this->get('/produits/diabliss-500g?quantity=1')
            ->assertOk()
            ->assertSee('13 500 XOF');
    }

    public function test_online_order_creates_lead_and_payment_then_redirects_to_saspay_checkout(): void
    {
        Http::fake([
            self::BASE.'/checkout-sessions/' => Http::response($this->checkoutResponse(), 201),
        ]);

        $product = $this->enableOnlinePayment();

        $response = $this->post('/commandes', $this->onlinePayload($product, ['quantity' => 2]));

        $response->assertRedirect('https://sandbox-checkout.saspay.me/checkout/abc');

        $lead = OrderLead::query()->firstOrFail();
        $payment = Payment::query()->firstOrFail();

        $this->assertSame(OrderLead::STATUS_NEW, $lead->status);
        $this->assertSame('online_payment', $lead->source);
        $this->assertSame('awa@example.com', $lead->email);
        $this->assertNotNull($lead->terms_accepted_at);
        $this->assertSame(2, $lead->quantity);

        $this->assertSame($lead->id, $payment->order_lead_id);
        $this->assertSame($lead->reference, $payment->order_reference);
        $this->assertSame(Payment::STATUS_PENDING, $payment->status);
        $this->assertSame(27000, $payment->amount);
        $this->assertSame('XOF', $payment->currency);
        $this->assertSame('sandbox', $payment->environment);
        $this->assertSame('sess-123', $payment->checkout_session_id);
        $this->assertSame('https://sandbox-checkout.saspay.me/checkout/abc', $payment->checkout_url);
        $this->assertSame(1, $payment->attempts);
        $this->assertSame('+2250700000000', $payment->customer_phone);
        $this->assertSame(48, strlen($payment->public_token));
        $this->assertDatabaseCount('payments', 1);

        Http::assertSent(function (ClientRequest $request) use ($lead, $payment) {
            $data = $request->data();

            return $request->method() === 'POST'
                && $request->url() === self::BASE.'/checkout-sessions/'
                && $request->hasHeader('Authorization', 'Bearer sk_test_fake_key')
                && $request->hasHeader('Accept', 'application/json')
                && $data['amount'] === '27000.00'
                && $data['currency'] === 'XOF'
                && $data['country'] === 'CI'
                && $data['customer_email'] === 'awa@example.com'
                && $data['customer_name'] === 'Awa Koné'
                && $data['customer_phone'] === '+2250700000000'
                && str_contains($data['description'], 'Diabliss 500 g')
                && str_contains($data['description'], $lead->reference)
                && $data['metadata']['order_reference'] === $lead->reference
                && $data['metadata']['payment_id'] === $payment->id
                && $data['return_url'] === rtrim(config('app.url'), '/').'/paiement/retour/'.$lead->reference.'?token='.$payment->public_token
                && ! array_key_exists('fee_charge_mode', $data);
        });
    }

    public function test_online_order_requires_email_terms_and_consent(): void
    {
        Http::fake();
        $product = $this->enableOnlinePayment();

        $payload = $this->onlinePayload($product, ['email' => '']);
        unset($payload['terms'], $payload['consent']);

        $this->from('/produits/diabliss-500g')
            ->post('/commandes', $payload)
            ->assertRedirect('/produits/diabliss-500g')
            ->assertSessionHasErrors(['email', 'terms', 'consent']);

        $this->assertDatabaseCount('order_leads', 0);
        $this->assertDatabaseCount('payments', 0);
        Http::assertNothingSent();
    }

    public function test_online_order_rejects_invalid_email(): void
    {
        Http::fake();
        $product = $this->enableOnlinePayment();

        $this->post('/commandes', $this->onlinePayload($product, ['email' => 'pas-un-email']))
            ->assertSessionHasErrors('email');

        $this->assertDatabaseCount('order_leads', 0);
        Http::assertNothingSent();
    }

    public function test_failed_checkout_initiation_keeps_lead_and_returns_to_received_page(): void
    {
        Http::fake([
            self::BASE.'/checkout-sessions/' => Http::response([
                'success' => false,
                'error' => ['message' => 'Réseau inconnu ou inactif : mtn_xx.', 'code' => 'invalid_method'],
                'code' => 422,
            ], 422),
        ]);

        $product = $this->enableOnlinePayment();

        $response = $this->post('/commandes', $this->onlinePayload($product));

        $lead = OrderLead::query()->firstOrFail();
        $payment = Payment::query()->firstOrFail();

        $response->assertRedirect(route('orders.received', ['reference' => $lead->reference]));
        $response->assertSessionHas('payment_error');

        $this->assertSame(OrderLead::STATUS_NEW, $lead->status);
        $this->assertSame(Payment::STATUS_INIT_FAILED, $payment->status);
        $this->assertNull($payment->checkout_url);
        $this->assertStringContainsString('Réseau inconnu ou inactif', (string) $payment->last_error);
        $this->assertNotNull($payment->failed_at);

        $received = $this->get(route('orders.received', ['reference' => $lead->reference]));
        $received->assertOk();
        $received->assertSee('Le paiement en ligne n’a pas pu être initié');
        $received->assertDontSee('https://wa.me/', false);
        $received->assertDontSee('WhatsApp');
        $received->assertDontSee('sk_test_fake_key');
    }

    public function test_incomplete_or_non_https_checkout_response_is_treated_as_init_failure(): void
    {
        Http::fake([
            self::BASE.'/checkout-sessions/' => Http::response([
                'success' => true,
                'data' => [
                    'id' => 'sess-123',
                    'slug' => 'slug-abc',
                    'checkout_url' => 'http://exemple-non-securise.test/checkout/abc',
                    'status' => 'PENDING',
                ],
                'code' => 201,
            ], 201),
        ]);

        $product = $this->enableOnlinePayment();

        $response = $this->post('/commandes', $this->onlinePayload($product));

        $lead = OrderLead::query()->firstOrFail();
        $payment = Payment::query()->firstOrFail();

        $response->assertRedirect(route('orders.received', ['reference' => $lead->reference]));

        $this->assertSame(OrderLead::STATUS_NEW, $lead->status);
        $this->assertSame(Payment::STATUS_INIT_FAILED, $payment->status);
        $this->assertNull($payment->checkout_url);
        $this->assertStringContainsString('URL de paiement hébergée', (string) $payment->last_error);
    }

    public function test_return_page_requires_a_valid_token(): void
    {
        Http::fake([
            self::BASE.'/checkout-sessions/' => Http::response($this->checkoutResponse(), 201),
        ]);

        $product = $this->enableOnlinePayment();
        $this->post('/commandes', $this->onlinePayload($product));

        $payment = Payment::query()->firstOrFail();

        $this->get('/paiement/retour/'.$payment->order_reference)->assertNotFound();
        $this->get('/paiement/retour/'.$payment->order_reference.'?token=invalide')->assertNotFound();
        $this->get('/paiement/retour/VD-000000-XXXX?token='.$payment->public_token)->assertNotFound();

        // Aucun appel de vérification n'a été déclenché par les requêtes refusées.
        Http::assertSentCount(1);
    }

    public function test_return_page_verifies_payment_and_marks_it_paid_without_confirming_the_order(): void
    {
        Http::fake([
            self::BASE.'/checkout-sessions/' => Http::response($this->checkoutResponse(), 201),
        ]);

        $product = $this->enableOnlinePayment();
        $this->post('/commandes', $this->onlinePayload($product));

        $lead = OrderLead::query()->firstOrFail();
        $payment = Payment::query()->firstOrFail();

        Http::fake([
            self::BASE.'/checkout-sessions/sess-123/status/' => Http::response([
                'success' => true,
                'data' => [
                    'id' => 'sess-123',
                    'slug' => 'slug-abc',
                    'status' => 'PAID',
                    'transaction_id' => 'tx-return-1',
                    'transaction_status' => 'SUCCESS',
                    'transaction_reference' => 'b1f2c3d4-5678-4e9a-9c1d-2e3f4a5b6c7d',
                ],
                'code' => 200,
            ], 200),
            self::BASE.'/payments/tx-return-1/verify/' => Http::response([
                'success' => true,
                'data' => [
                    'id' => 'tx-return-1',
                    'reference' => 'TXN-RET-1',
                    'status' => 'SUCCESS',
                    'transaction_type' => 'PAIEMENT',
                    'flow_direction' => 'INBOUND',
                    'requested_amount' => '27000.00',
                    'net_amount' => '27000.00',
                    'debited_amount' => '28053.00',
                    'client_fee' => '1053.00',
                    'currency' => 'XOF',
                    'network' => '5e6f7a8b-9c0d-4e1f-8a2b-3c4d5e6f7a8b',
                ],
                'code' => 200,
            ], 200),
        ]);

        $returnUrl = '/paiement/retour/'.$payment->order_reference.'?token='.$payment->public_token;

        $response = $this->get($returnUrl);

        $response->assertOk();
        $response->assertSee('Paiement confirmé');
        $response->assertSee('27 000 XOF');
        $response->assertSee('noindex', false);
        $response->assertSee('Votre commande n’est pas encore expédiée');
        $response->assertSee('Confirmer la livraison via WhatsApp');
        $response->assertSee('https://wa.me/', false);

        $payment->refresh();
        $lead->refresh();

        $this->assertSame(Payment::STATUS_PAID, $payment->status);
        $this->assertNotNull($payment->paid_at);
        $this->assertNotNull($payment->last_verified_at);
        $this->assertSame('PAID', $payment->provider_status);
        $this->assertSame('tx-return-1', $payment->transaction_id);
        $this->assertSame('TXN-RET-1', $payment->transaction_reference);
        $this->assertSame('SUCCESS', $payment->transaction_status);
        $this->assertSame('28053.00', $payment->charged_amount);
        $this->assertSame('1053.00', $payment->fees_amount);

        // La demande de commande n'est jamais confirmée automatiquement.
        $this->assertSame(OrderLead::STATUS_NEW, $lead->status);

        // Le statut de session ne suffit pas : la transaction est vérifiée
        // (montant, devise, type) avant de marquer le paiement comme payé.
        Http::assertSentCount(2);
        Http::assertSent(fn (ClientRequest $request) => $request->method() === 'GET'
            && $request->url() === self::BASE.'/checkout-sessions/sess-123/status/'
            && $request->hasHeader('Authorization', 'Bearer sk_test_fake_key'));
        Http::assertSent(fn (ClientRequest $request) => $request->method() === 'GET'
            && $request->url() === self::BASE.'/payments/tx-return-1/verify/'
            && $request->hasHeader('Authorization', 'Bearer sk_test_fake_key'));

        // Un second affichage d'un paiement déjà payé ne rappelle pas SasPay.
        $this->get($returnUrl)->assertOk()->assertSee('Paiement confirmé');
        Http::assertSentCount(2);
        $this->assertSame($lead->status, $lead->fresh()->status);
    }

    public function test_session_paid_with_pending_transaction_never_marks_payment_paid(): void
    {
        Http::fake([
            self::BASE.'/checkout-sessions/' => Http::response($this->checkoutResponse(), 201),
        ]);

        $product = $this->enableOnlinePayment();
        $this->post('/commandes', $this->onlinePayload($product));

        $payment = Payment::query()->firstOrFail();
        $returnUrl = '/paiement/retour/'.$payment->order_reference.'?token='.$payment->public_token;

        Http::fake([
            self::BASE.'/checkout-sessions/sess-123/status/' => Http::response([
                'success' => true,
                'data' => [
                    'id' => 'sess-123',
                    'status' => 'PAID',
                    'transaction_id' => 'tx-check-1',
                    'transaction_status' => 'PENDING',
                ],
                'code' => 200,
            ], 200),
            self::BASE.'/payments/tx-check-1/verify/' => Http::response([
                'success' => true,
                'data' => [
                    'id' => 'tx-check-1',
                    'reference' => 'TXN-CHECK-1',
                    'status' => 'PENDING',
                    'transaction_type' => 'PAIEMENT',
                    'flow_direction' => 'INBOUND',
                    'requested_amount' => '27000.00',
                    'currency' => 'XOF',
                ],
                'code' => 200,
            ], 200),
        ]);

        $this->get($returnUrl)->assertOk()->assertSee('Paiement en attente de confirmation');
        $this->assertSame(Payment::STATUS_PENDING, $payment->fresh()->status);
        $this->assertNull($payment->fresh()->paid_at);
        $this->assertSame('tx-check-1', $payment->fresh()->transaction_id);
        Http::assertSent(fn (ClientRequest $request) => $request->url() === self::BASE.'/payments/tx-check-1/verify/');
    }

    public function test_session_paid_with_mismatched_verified_amount_never_marks_payment_paid(): void
    {
        Http::fake([
            self::BASE.'/checkout-sessions/' => Http::response($this->checkoutResponse(), 201),
        ]);

        $product = $this->enableOnlinePayment();
        $this->post('/commandes', $this->onlinePayload($product));

        $payment = Payment::query()->firstOrFail();
        $returnUrl = '/paiement/retour/'.$payment->order_reference.'?token='.$payment->public_token;

        Http::fake([
            self::BASE.'/checkout-sessions/sess-123/status/' => Http::response([
                'success' => true,
                'data' => [
                    'id' => 'sess-123',
                    'status' => 'PAID',
                    'transaction_id' => 'tx-check-2',
                    'transaction_status' => 'SUCCESS',
                ],
                'code' => 200,
            ], 200),
            self::BASE.'/payments/tx-check-2/verify/' => Http::response([
                'success' => true,
                'data' => [
                    'id' => 'tx-check-2',
                    'reference' => 'TXN-CHECK-2',
                    'status' => 'SUCCESS',
                    'transaction_type' => 'PAIEMENT',
                    'flow_direction' => 'INBOUND',
                    'requested_amount' => '100.00',
                    'currency' => 'XOF',
                ],
                'code' => 200,
            ], 200),
        ]);

        $this->get($returnUrl)->assertOk()->assertSee('Paiement en attente de confirmation');
        $this->assertSame(Payment::STATUS_PENDING, $payment->fresh()->status);
        $this->assertNull($payment->fresh()->paid_at);
        $this->assertStringContainsString('Montant ou devise incohérent', (string) $payment->fresh()->last_error);
    }

    public function test_return_page_shows_pending_status_without_marking_paid(): void
    {
        Http::fake([
            self::BASE.'/checkout-sessions/' => Http::response($this->checkoutResponse(), 201),
        ]);

        $product = $this->enableOnlinePayment();
        $this->post('/commandes', $this->onlinePayload($product));

        $payment = Payment::query()->firstOrFail();
        $lead = OrderLead::query()->firstOrFail();

        Http::fake([
            self::BASE.'/checkout-sessions/sess-123/status/' => Http::response([
                'success' => true,
                'data' => [
                    'id' => 'sess-123',
                    'status' => 'PENDING',
                    'transaction_id' => null,
                    'transaction_status' => null,
                    'transaction_reference' => null,
                ],
                'code' => 200,
            ], 200),
        ]);

        $response = $this->get('/paiement/retour/'.$payment->order_reference.'?token='.$payment->public_token);

        $response->assertOk();
        $response->assertSee('Paiement en attente de confirmation');
        $response->assertSee('Reprendre le paiement');
        $response->assertSee('https://sandbox-checkout.saspay.me/checkout/abc', false);
        $response->assertDontSee('https://wa.me/', false);
        $response->assertDontSee('WhatsApp');

        $payment->refresh();
        $this->assertSame(Payment::STATUS_PENDING, $payment->status);
        $this->assertNull($payment->paid_at);
        $this->assertNotNull($payment->last_verified_at);
        $this->assertSame('PENDING', $payment->provider_status);
        $this->assertSame(OrderLead::STATUS_NEW, $lead->fresh()->status);
    }

    public function test_return_page_verifies_transaction_when_session_is_paid_without_final_status(): void
    {
        Http::fake([
            self::BASE.'/checkout-sessions/' => Http::response($this->checkoutResponse(), 201),
        ]);

        $product = $this->enableOnlinePayment();
        $this->post('/commandes', $this->onlinePayload($product));

        $payment = Payment::query()->firstOrFail();

        Http::fake([
            self::BASE.'/checkout-sessions/sess-123/status/' => Http::response([
                'success' => true,
                'data' => [
                    'id' => 'sess-123',
                    'status' => 'PAID',
                    'transaction_id' => 'tx-verify-9',
                    'transaction_status' => 'PENDING',
                    'transaction_reference' => 'TXN-VERIFY-9',
                ],
                'code' => 200,
            ], 200),
            self::BASE.'/payments/tx-verify-9/verify/' => Http::response([
                'success' => true,
                'data' => [
                    'id' => 'tx-verify-9',
                    'reference' => 'TXN-VERIFY-9',
                    'status' => 'SUCCESS',
                    'transaction_type' => 'PAIEMENT',
                    'flow_direction' => 'INBOUND',
                    'requested_amount' => '27000.00',
                    'net_amount' => '27000.00',
                    'charged' => '27675.00',
                    'client_fee' => '675.00',
                    'currency' => 'XOF',
                    'network' => 'wave_ci',
                ],
                'code' => 200,
            ], 200),
        ]);

        $response = $this->get('/paiement/retour/'.$payment->order_reference.'?token='.$payment->public_token);

        $response->assertOk();
        $response->assertSee('Paiement confirmé');

        $payment->refresh();
        $this->assertSame(Payment::STATUS_PAID, $payment->status);
        $this->assertSame('tx-verify-9', $payment->transaction_id);
        $this->assertSame('SUCCESS', $payment->transaction_status);
        $this->assertSame('wave_ci', $payment->network);
        $this->assertSame('27675.00', $payment->charged_amount);
        $this->assertSame('675.00', $payment->fees_amount);
        $this->assertSame('27000.00', $payment->net_amount);

        Http::assertSentCount(2);
    }

    public function test_expired_session_offers_retry_and_retry_creates_a_new_session_for_the_same_payment(): void
    {
        Http::fake([
            self::BASE.'/checkout-sessions/' => Http::sequence()
                ->push($this->checkoutResponse('sess-old', 'https://sandbox-checkout.saspay.me/checkout/old'), 201)
                ->push($this->checkoutResponse('sess-new', 'https://sandbox-checkout.saspay.me/checkout/new'), 201),
            self::BASE.'/checkout-sessions/sess-old/status/' => Http::response([
                'success' => true,
                'data' => [
                    'id' => 'sess-old',
                    'status' => 'EXPIRED',
                    'transaction_id' => null,
                    'transaction_status' => null,
                ],
                'code' => 200,
            ], 200),
            self::BASE.'/checkout-sessions/sess-new/status/' => Http::response([
                'success' => true,
                'data' => [
                    'id' => 'sess-new',
                    'status' => 'PENDING',
                    'transaction_id' => null,
                    'transaction_status' => null,
                ],
                'code' => 200,
            ], 200),
        ]);

        $product = $this->enableOnlinePayment();
        $this->post('/commandes', $this->onlinePayload($product, ['quantity' => 1]));

        $payment = Payment::query()->firstOrFail();
        $lead = OrderLead::query()->firstOrFail();

        $returnUrl = '/paiement/retour/'.$payment->order_reference.'?token='.$payment->public_token;

        $this->get($returnUrl)
            ->assertOk()
            ->assertSee('Session de paiement expirée')
            ->assertSee('Réessayer le paiement')
            ->assertDontSee('https://wa.me/', false)
            ->assertDontSee('WhatsApp');

        $this->assertSame(Payment::STATUS_EXPIRED, $payment->fresh()->status);
        $this->assertNotNull($payment->fresh()->failed_at);

        $retry = $this->post('/paiement/'.$payment->order_reference.'/relancer', [
            'token' => $payment->public_token,
        ]);

        $retry->assertRedirect('https://sandbox-checkout.saspay.me/checkout/new');

        $payment->refresh();
        $this->assertSame(Payment::STATUS_PENDING, $payment->status);
        $this->assertSame('sess-new', $payment->checkout_session_id);
        $this->assertSame('https://sandbox-checkout.saspay.me/checkout/new', $payment->checkout_url);
        $this->assertSame(2, $payment->attempts);
        $this->assertNull($payment->failed_at);
        $this->assertDatabaseCount('payments', 1);
        $this->assertSame(OrderLead::STATUS_NEW, $lead->fresh()->status);

        Http::assertSentCount(3);
    }

    public function test_retry_rejects_invalid_token_and_never_reinitiates_a_paid_payment(): void
    {
        Http::fake([
            self::BASE.'/checkout-sessions/' => Http::response($this->checkoutResponse(), 201),
        ]);

        $product = $this->enableOnlinePayment();
        $this->post('/commandes', $this->onlinePayload($product));

        $payment = Payment::query()->firstOrFail();

        $this->post('/paiement/'.$payment->order_reference.'/relancer', ['token' => 'mauvais'])
            ->assertNotFound();

        $payment->update(['status' => Payment::STATUS_PAID, 'paid_at' => now()]);

        $this->post('/paiement/'.$payment->order_reference.'/relancer', ['token' => $payment->public_token])
            ->assertRedirect('/paiement/retour/'.$payment->order_reference.'?token='.$payment->public_token);

        $this->assertSame(Payment::STATUS_PAID, $payment->fresh()->status);
        Http::assertSentCount(1);
    }

    public function test_retry_is_refused_when_online_payment_became_unavailable(): void
    {
        Http::fake([
            self::BASE.'/checkout-sessions/' => Http::sequence()
                ->push($this->checkoutResponse('sess-old', 'https://sandbox-checkout.saspay.me/checkout/old'), 201)
                ->push($this->checkoutResponse('sess-new', 'https://sandbox-checkout.saspay.me/checkout/new'), 201),
            self::BASE.'/checkout-sessions/sess-old/status/' => Http::response([
                'success' => true,
                'data' => ['id' => 'sess-old', 'status' => 'CANCELLED', 'transaction_id' => null, 'transaction_status' => null],
                'code' => 200,
            ], 200),
        ]);

        $product = $this->enableOnlinePayment();
        $this->post('/commandes', $this->onlinePayload($product));

        $payment = Payment::query()->firstOrFail();

        // La page de retour constate l'annulation de la session auprès de SasPay.
        $this->get('/paiement/retour/'.$payment->order_reference.'?token='.$payment->public_token)
            ->assertOk()
            ->assertSee('Session de paiement annulée');

        $this->assertSame(Payment::STATUS_CANCELLED, $payment->fresh()->status);

        // Les CGV sont retirées : le paiement en ligne n'est plus proposé.
        Page::query()->where('slug', 'conditions-generales-vente')->update(['is_published' => false]);

        $this->post('/paiement/'.$payment->order_reference.'/relancer', ['token' => $payment->public_token])
            ->assertRedirect('/paiement/retour/'.$payment->order_reference.'?token='.$payment->public_token)
            ->assertSessionHas('payment_error');

        $this->assertSame(Payment::STATUS_CANCELLED, $payment->fresh()->status);
        Http::assertSentCount(2);
    }

    public function test_guest_pages_never_leak_the_saspay_api_key(): void
    {
        Http::fake([
            self::BASE.'/checkout-sessions/' => Http::response($this->checkoutResponse(), 201),
            self::BASE.'/checkout-sessions/*/status/' => Http::response([
                'success' => true,
                'data' => ['id' => 'sess-123', 'status' => 'PENDING', 'transaction_id' => null, 'transaction_status' => null],
                'code' => 200,
            ], 200),
        ]);

        $product = $this->enableOnlinePayment();
        $this->post('/commandes', $this->onlinePayload($product));

        $payment = Payment::query()->firstOrFail();

        $this->get('/produits/diabliss-500g')->assertOk()->assertDontSee('sk_test_fake_key');
        $this->get('/paiement/retour/'.$payment->order_reference.'?token='.$payment->public_token)
            ->assertOk()
            ->assertDontSee('sk_test_fake_key');
    }
}
