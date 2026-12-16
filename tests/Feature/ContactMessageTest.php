<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactMessageTest extends TestCase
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
        return array_merge([
            'name' => 'Koffi Yao',
            'email' => 'koffi@example.test',
            'phone' => '',
            'subject' => 'Question sur la livraison',
            'message' => 'Bonjour, livrez-vous à Yopougon le samedi ? Merci.',
            'consent' => '1',
            'website' => '',
        ], $overrides);
    }

    public function test_a_valid_message_is_recorded(): void
    {
        $response = $this->post('/contact', $this->validPayload());

        $response->assertRedirect(route('contact'));
        $response->assertSessionHas('contact_status');
        $response->assertSessionHas('contact_reference');

        $message = ContactMessage::query()->firstOrFail();

        $this->assertSame(ContactMessage::STATUS_NEW, $message->status);
        $this->assertSame('Question sur la livraison', $message->subject);
    }

    public function test_phone_alone_is_enough_to_submit(): void
    {
        $this->post('/contact', $this->validPayload(['email' => '', 'phone' => '+225 07 00 00 00 00']))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseCount('contact_messages', 1);
    }

    public function test_email_or_phone_is_required(): void
    {
        $this->post('/contact', $this->validPayload(['email' => '', 'phone' => '']))
            ->assertSessionHasErrors(['email', 'phone']);

        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_consent_and_honeypot_are_enforced(): void
    {
        $this->post('/contact', $this->validPayload(['consent' => '0']))
            ->assertSessionHasErrors('consent');

        $this->post('/contact', $this->validPayload(['website' => 'spam']))
            ->assertSessionHasErrors('website');

        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_message_must_be_long_enough(): void
    {
        $this->post('/contact', $this->validPayload(['message' => 'Court']))
            ->assertSessionHasErrors('message');

        $this->assertDatabaseCount('contact_messages', 0);
    }
}
