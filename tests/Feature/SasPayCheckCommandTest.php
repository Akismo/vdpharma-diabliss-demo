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

class SasPayCheckCommandTest extends TestCase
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
        ]);

        $this->seed();
    }

    public function test_saspay_check_command_reports_configuration_and_networks(): void
    {
        Http::fake([
            self::BASE.'/countries/' => Http::response([
                'success' => true,
                'data' => [['code' => 'CI', 'name' => 'Côte d’Ivoire']],
                'code' => 200,
            ], 200),
            self::BASE.'/pricing/my-rates/' => Http::response([
                'success' => true,
                'data' => [[
                    'country_code' => 'CI',
                    'country_name' => 'Côte d’Ivoire',
                    'currency' => 'XOF',
                    'network_code' => 'orange_ci',
                    'network_name' => 'Orange Money',
                    'payin' => [
                        'available' => true,
                        'otp_required' => true,
                        'tiers' => [[
                            'min_amount' => '0.00',
                            'max_amount' => '500000.00',
                            'percent' => '2.500',
                            'fixed' => '0.00',
                            'fee_charge_mode' => 'ADD_ON',
                        ]],
                    ],
                ]],
                'code' => 200,
            ], 200),
        ]);

        $this->artisan('saspay:check')
            ->expectsOutputToContain('Paiement en ligne activé (SASPAY_ENABLED) : oui')
            ->expectsOutputToContain('Événements recommandés')
            ->expectsOutputToContain('orange_ci')
            ->expectsOutputToContain('OTP pré-paiement requis')
            ->expectsOutputToContain('Configuration SasPay complète')
            ->doesntExpectOutputToContain('sk_test_fake_key')
            ->assertExitCode(0);

        Http::assertSent(fn (ClientRequest $request) => $request->url() === self::BASE.'/countries/'
            && ! $request->hasHeader('Authorization'));
        Http::assertSent(fn (ClientRequest $request) => $request->url() === self::BASE.'/pricing/my-rates/'
            && $request->hasHeader('Authorization', 'Bearer sk_test_fake_key'));
    }

    public function test_saspay_check_command_fails_when_enabled_without_api_key(): void
    {
        config(['saspay.api_key' => null]);

        $this->artisan('saspay:check', ['--offline' => true])
            ->expectsOutputToContain('Clé API (SASPAY_API_KEY) : absente')
            ->expectsOutputToContain('Option --offline')
            ->assertExitCode(1);
    }

    public function test_saspay_check_command_reports_api_error_and_fails(): void
    {
        Http::fake([
            self::BASE.'/countries/' => Http::response(['message' => 'Service indisponible'], 503),
            self::BASE.'/pricing/my-rates/' => Http::response([
                'success' => false,
                'error' => ['message' => 'Clé invalide', 'code' => 'invalid_api_key'],
                'code' => 401,
            ], 401),
        ]);

        $this->artisan('saspay:check')
            ->expectsOutputToContain('API SasPay injoignable')
            ->assertExitCode(1);
    }

    public function test_verify_pending_payments_command_refreshes_pending_payments(): void
    {
        $product = Product::query()->where('slug', 'diabliss-500g')->firstOrFail();
        $product->update([
            'price_amount' => 13500,
            'price_status' => Product::PRICE_CONFIRMED,
            'availability_status' => Product::AVAILABILITY_AVAILABLE,
        ]);
        Page::query()->where('slug', 'conditions-generales-vente')->update(['is_published' => true]);

        $lead = OrderLead::query()->create([
            'product_id' => $product->id,
            'customer_name' => 'Awa Koné',
            'phone' => '+225 07 00 00 00 00',
            'email' => 'awa@example.com',
            'quantity' => 1,
            'source' => 'online_payment',
            'status' => OrderLead::STATUS_NEW,
            'terms_accepted_at' => now(),
        ]);

        $payment = Payment::query()->create([
            'order_lead_id' => $lead->id,
            'order_reference' => $lead->reference,
            'environment' => 'sandbox',
            'status' => Payment::STATUS_PENDING,
            'amount' => 13500,
            'currency' => 'XOF',
            'description' => 'Commande test',
            'customer_name' => 'Awa Koné',
            'customer_email' => 'awa@example.com',
            'customer_phone' => '+225 07 00 00 00 00',
            'country' => 'CI',
            'checkout_session_id' => 'sess-cron-1',
            'checkout_url' => 'https://sandbox-checkout.saspay.me/checkout/cron',
            'public_token' => Payment::generatePublicToken(),
            'attempts' => 1,
        ]);

        Http::fake([
            self::BASE.'/checkout-sessions/sess-cron-1/status/' => Http::response([
                'success' => true,
                'data' => [
                    'id' => 'sess-cron-1',
                    'status' => 'PAID',
                    'transaction_id' => 'tx-cron-1',
                    'transaction_status' => 'SUCCESS',
                    'transaction_reference' => 'b1f2c3d4-5678-4e9a-9c1d-2e3f4a5b6c7d',
                ],
                'code' => 200,
            ], 200),
            self::BASE.'/payments/tx-cron-1/verify/' => Http::response([
                'success' => true,
                'data' => [
                    'id' => 'tx-cron-1',
                    'reference' => 'TXN-CRON-1',
                    'status' => 'SUCCESS',
                    'transaction_type' => 'PAIEMENT',
                    'flow_direction' => 'INBOUND',
                    'requested_amount' => '13500.00',
                    'net_amount' => '13500.00',
                    'currency' => 'XOF',
                ],
                'code' => 200,
            ], 200),
        ]);

        $this->artisan('payments:verify-pending')
            ->expectsOutputToContain('1 changement(s) de statut')
            ->assertExitCode(0);

        $payment->refresh();
        $this->assertSame(Payment::STATUS_PAID, $payment->status);
        $this->assertSame('TXN-CRON-1', $payment->transaction_reference);
        $this->assertNotNull($payment->last_verified_at);
        $this->assertSame(OrderLead::STATUS_NEW, $lead->fresh()->status);

        Http::assertSent(fn (ClientRequest $request) => $request->url() === self::BASE.'/checkout-sessions/sess-cron-1/status/');
        Http::assertSent(fn (ClientRequest $request) => $request->url() === self::BASE.'/payments/tx-cron-1/verify/');
    }

    public function test_verify_pending_payments_command_does_nothing_when_no_pending_payment(): void
    {
        Http::fake();

        $this->artisan('payments:verify-pending')
            ->expectsOutputToContain('Aucun paiement en attente')
            ->assertExitCode(0);

        Http::assertNothingSent();
    }
}
