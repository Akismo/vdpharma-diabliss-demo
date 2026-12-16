<?php

namespace Tests\Feature;

use App\Filament\Resources\Payments\PaymentResource;
use App\Models\OrderLead;
use App\Models\Payment;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SasPayAdminTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'vdpharma.admin.email' => 'admin@example.test',
            'vdpharma.admin.password' => 'Test-Password-2026!',
        ]);

        $this->seed();
    }

    private function userWithRole(string $role, string $email): User
    {
        $user = User::query()->create([
            'name' => 'Test '.$role,
            'email' => $email,
            'password' => 'Test-Password-2026!',
        ]);
        $user->assignRole($role);

        return $user;
    }

    private function makePayment(): Payment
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

        return Payment::query()->create([
            'order_lead_id' => $lead->id,
            'order_reference' => $lead->reference,
            'environment' => 'sandbox',
            'status' => Payment::STATUS_PAID,
            'amount' => 13500,
            'currency' => 'XOF',
            'description' => 'Commande '.$lead->reference.' — Diabliss 500 g × 1',
            'customer_name' => 'Awa Koné',
            'customer_email' => 'awa@example.com',
            'customer_phone' => '+225 07 00 00 00 00',
            'country' => 'CI',
            'checkout_session_id' => 'sess-admin-1',
            'transaction_id' => 'tx-admin-1',
            'transaction_reference' => 'TXN-ADMIN-1',
            'transaction_status' => 'SUCCESS',
            'provider_status' => 'PAID',
            'network' => 'orange_ci',
            'net_amount' => '13500.00',
            'charged_amount' => '13837.50',
            'fees_amount' => '337.50',
            'paid_at' => now(),
            'public_token' => Payment::generatePublicToken(),
            'attempts' => 1,
        ]);
    }

    public function test_admin_can_access_payments_and_related_order_views(): void
    {
        $payment = $this->makePayment();
        $admin = User::query()->where('email', 'admin@example.test')->firstOrFail();

        $this->actingAs($admin);

        $this->get('/admin')->assertOk();
        $this->get('/admin/payments')->assertOk();
        $this->get('/admin/payments/'.$payment->id)->assertOk();
        $this->get('/admin/order-leads')->assertOk();
        $this->get('/admin/order-leads/'.$payment->order_lead_id)->assertOk();
        $this->get('/admin/order-leads/'.$payment->order_lead_id.'/edit')->assertOk();
        $this->get('/admin/payment-webhook-logs')->assertOk();

        // Ressource en lecture seule : pas de création ni de suppression.
        $this->get('/admin/payments/create')->assertNotFound();
        $this->assertFalse(PaymentResource::canDelete($payment));
        $this->assertFalse(PaymentResource::canEdit($payment));
    }

    public function test_orders_role_can_view_payments(): void
    {
        $payment = $this->makePayment();

        $orders = $this->userWithRole('orders', 'orders@example.test');

        $this->actingAs($orders)->get('/admin/payments')->assertOk();
        $this->actingAs($orders)->get('/admin/payments/'.$payment->id)->assertOk();
        $this->assertTrue($orders->can('payments.view'));
        $this->assertTrue($orders->can('payments.update'));
    }

    public function test_editor_cannot_access_payments(): void
    {
        $payment = $this->makePayment();

        $editor = $this->userWithRole('editor', 'editor@example.test');

        $this->actingAs($editor)->get('/admin/payments')->assertForbidden();
        $this->actingAs($editor)->get('/admin/payments/'.$payment->id)->assertForbidden();
        $this->actingAs($editor)->get('/admin/payment-webhook-logs')->assertForbidden();
        $this->assertFalse($editor->can('payments.view'));
    }

    public function test_payments_navigation_badge_and_filter_options_are_consistent(): void
    {
        $payment = $this->makePayment();
        $payment->update(['status' => Payment::STATUS_PENDING, 'paid_at' => null]);

        $this->assertSame('1', PaymentResource::getNavigationBadge());
        $this->assertSame('Payé', Payment::statusLabel(Payment::STATUS_PAID));
        $this->assertSame('13 500 XOF', $payment->fresh()->formatted_amount);
        $this->assertSame('pending', $payment->fresh()->status);
        $this->assertTrue($payment->fresh()->isPending());
    }
}
