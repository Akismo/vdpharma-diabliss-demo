<?php

namespace Tests\Feature;

use App\Models\OrderLead;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderLeadTest extends TestCase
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

    private function validPayload(array $overrides = []): array
    {
        $product = Product::query()->where('slug', 'diabliss-500g')->firstOrFail();

        return array_merge([
            'product_id' => $product->id,
            'customer_name' => 'Awa Koné',
            'phone' => '+225 07 00 00 00 00',
            'commune' => 'Cocody',
            'quantity' => 2,
            'message' => 'Livraison en soirée.',
            'consent' => '1',
            'website' => '',
        ], $overrides);
    }

    public function test_a_valid_order_request_is_stored_as_new_and_never_auto_confirmed(): void
    {
        $response = $this->post('/commandes', $this->validPayload());

        $lead = OrderLead::query()->firstOrFail();

        $this->assertSame(OrderLead::STATUS_NEW, $lead->status);
        $this->assertSame('Awa Koné', $lead->customer_name);
        $this->assertMatchesRegularExpression('/^VD-\d{6}-[A-Z0-9]{4}$/', $lead->reference);
        $this->assertTrue($product = Product::query()->where('slug', 'diabliss-500g')->firstOrFail()->price_is_pending);

        $response->assertRedirect(route('orders.received', ['reference' => $lead->reference]));
        $response->assertSessionHas('order_reference', $lead->reference);

        $received = $this->get(route('orders.received', ['reference' => $lead->reference]));
        $received->assertOk();
        $received->assertSee('La commande n’est pas encore confirmée');
        $received->assertSee($lead->reference);
        $received->assertDontSee('https://wa.me/', false);
        $received->assertDontSee('WhatsApp');
    }

    public function test_consent_is_required(): void
    {
        $payload = $this->validPayload();
        unset($payload['consent']);

        $this->from('/produits/diabliss-500g')
            ->post('/commandes', $payload)
            ->assertRedirect('/produits/diabliss-500g')
            ->assertSessionHasErrors('consent');

        $this->assertDatabaseCount('order_leads', 0);
    }

    public function test_honeypot_field_blocks_bots(): void
    {
        $this->post('/commandes', $this->validPayload(['website' => 'https://spam.example']))
            ->assertSessionHasErrors('website');

        $this->assertDatabaseCount('order_leads', 0);
    }

    public function test_quantity_and_phone_are_validated(): void
    {
        $this->post('/commandes', $this->validPayload(['quantity' => 0, 'phone' => '123']))
            ->assertSessionHasErrors(['quantity', 'phone']);

        $this->assertDatabaseCount('order_leads', 0);
    }

    public function test_unpublished_product_cannot_be_ordered(): void
    {
        $product = Product::query()->where('slug', 'diabliss-200g')->firstOrFail();
        $product->update(['is_published' => false]);

        $this->post('/commandes', $this->validPayload(['product_id' => $product->id]))
            ->assertNotFound();

        $this->assertDatabaseCount('order_leads', 0);
    }

    public function test_received_page_and_session_do_not_expose_whatsapp_before_payment(): void
    {
        $response = $this->post('/commandes', $this->validPayload());

        $response->assertSessionMissing('order_whatsapp');

        $lead = OrderLead::query()->firstOrFail();

        $this->get(route('orders.received', ['reference' => $lead->reference]))
            ->assertOk()
            ->assertDontSee('https://wa.me/', false)
            ->assertDontSee('WhatsApp');
    }
}
