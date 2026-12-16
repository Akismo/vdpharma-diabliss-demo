<?php

namespace Tests\Feature;

use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAccessTest extends TestCase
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

    public function test_guests_are_redirected_from_admin_to_login(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/products')->assertRedirect('/admin/login');
    }

    public function test_seeded_admin_can_access_the_panel(): void
    {
        $admin = User::query()->where('email', 'admin@example.test')->firstOrFail();

        $this->assertTrue($admin->hasRole('admin'));

        $this->actingAs($admin)->get('/admin')->assertOk();
        $this->actingAs($admin)->get('/admin/products')->assertOk();
        $this->actingAs($admin)->get('/admin/products/diabliss-500g')->assertOk();
        $this->actingAs($admin)->get('/admin/order-leads')->assertOk();
        $this->actingAs($admin)->get('/admin/contact-messages')->assertOk();
        $this->actingAs($admin)->get('/admin/faqs')->assertOk();
        $this->actingAs($admin)->get('/admin/ingredients')->assertOk();
        $this->actingAs($admin)->get('/admin/recipes')->assertOk();
        $this->actingAs($admin)->get('/admin/pages')->assertOk();
        $this->actingAs($admin)->get('/admin/banners')->assertOk();
        $this->actingAs($admin)->get('/admin/site-settings')->assertOk();
        $this->actingAs($admin)->get('/admin/users')->assertOk();
        $this->actingAs($admin)->get('/admin/roles')->assertOk();
        $this->actingAs($admin)->get('/admin/activity-logs')->assertOk();
    }

    public function test_editor_can_manage_content_but_not_users_or_settings(): void
    {
        $editor = $this->userWithRole('editor', 'editor@example.test');

        $this->actingAs($editor)->get('/admin')->assertOk();
        $this->actingAs($editor)->get('/admin/faqs')->assertOk();
        $this->actingAs($editor)->get('/admin/pages')->assertOk();
        $this->actingAs($editor)->get('/admin/products')->assertOk();
        $this->actingAs($editor)->get('/admin/users')->assertForbidden();
        $this->actingAs($editor)->get('/admin/site-settings')->assertForbidden();
        $this->actingAs($editor)->get('/admin/roles')->assertForbidden();
    }

    public function test_orders_role_can_handle_leads_but_not_content(): void
    {
        $orders = $this->userWithRole('orders', 'orders@example.test');

        $this->actingAs($orders)->get('/admin/order-leads')->assertOk();
        $this->actingAs($orders)->get('/admin/contact-messages')->assertOk();
        $this->actingAs($orders)->get('/admin/faqs')->assertForbidden();
        $this->actingAs($orders)->get('/admin/users')->assertForbidden();
        $this->actingAs($orders)->get('/admin/site-settings')->assertForbidden();
    }

    public function test_user_without_role_cannot_access_the_panel(): void
    {
        $user = User::query()->create([
            'name' => 'Sans rôle',
            'email' => 'norole@example.test',
            'password' => 'Test-Password-2026!',
        ]);

        $this->assertFalse($user->canAccessPanel(Filament::getPanel('admin')));
    }
}
