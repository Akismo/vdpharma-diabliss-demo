<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Product;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ActivityLogTest extends TestCase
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

    private function admin(): User
    {
        return User::query()->where('email', 'admin@example.test')->firstOrFail();
    }

    public function test_price_change_made_by_an_admin_is_logged_with_old_and_new_values(): void
    {
        $product = Product::query()->where('slug', 'diabliss-500g')->firstOrFail();

        $this->actingAs($this->admin());

        $product->update([
            'price_amount' => 13500,
            'price_status' => Product::PRICE_CONFIRMED,
        ]);

        $log = ActivityLog::query()->where('event', ActivityLog::EVENT_UPDATED)->firstOrFail();

        $this->assertSame($product->id, $log->subject_id);
        $this->assertSame($this->admin()->id, $log->user_id);
        $this->assertSame('Diabliss 500 g', $log->subject_label);
        $this->assertSame(['old' => null, 'new' => 13500], $log->changes['price_amount']);
        $this->assertSame(['old' => 'pending', 'new' => 'confirmed'], $log->changes['price_status']);

        $summary = $log->changes_summary;
        $this->assertStringContainsString('Prix : vide → 13 500 XOF', $summary);
        $this->assertStringContainsString('Statut du prix : À confirmer → Confirmé', $summary);
    }

    public function test_changes_made_outside_the_admin_panel_are_not_logged(): void
    {
        $product = Product::query()->where('slug', 'diabliss-200g')->firstOrFail();
        $product->update(['is_published' => false]);

        $this->assertDatabaseCount('activity_logs', 0);
    }

    public function test_content_and_setting_edits_are_logged(): void
    {
        $this->actingAs($this->admin());

        $setting = SiteSetting::query()->where('key', 'whatsapp_order_number')->firstOrFail();
        $setting->update(['value' => '2250700000000']);

        $log = ActivityLog::query()->firstOrFail();
        $this->assertSame('Paramètre du site', $log->subject_type_label);
        $this->assertSame('Numéro WhatsApp (format international)', $log->subject_label);
        $this->assertSame('2250777057015', $log->changes['value']['old']);
        $this->assertSame('2250700000000', $log->changes['value']['new']);
    }

    public function test_activity_log_is_visible_to_administrators(): void
    {
        $this->actingAs($this->admin())->get('/admin/activity-logs')->assertOk();
    }

    public function test_activity_log_is_forbidden_to_editors(): void
    {
        $editor = User::query()->create([
            'name' => 'Éditeur',
            'email' => 'editor@example.test',
            'password' => 'Test-Password-2026!',
        ]);
        $editor->assignRole('editor');

        $this->actingAs($editor)->get('/admin/activity-logs')->assertForbidden();
    }
}
