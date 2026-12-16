<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoTest extends TestCase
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

    public function test_sitemap_lists_published_pages_and_products(): void
    {
        $response = $this->get('/sitemap.xml');

        $response->assertOk();
        $this->assertStringStartsWith('application/xml', (string) $response->headers->get('Content-Type'));

        $content = $response->getContent();

        $this->assertStringContainsString('<urlset', $content);
        $this->assertStringContainsString(url('/produits/diabliss-500g'), $content);
        $this->assertStringContainsString(url('/produits/diabliss-200g'), $content);
        $this->assertStringContainsString(url('/composition'), $content);
        $this->assertStringContainsString(url('/recettes/infusion-gingembre-cannelle'), $content);

        // Les conditions générales de vente ne sont pas publiées (en attente de validation).
        $this->assertStringNotContainsString(url('/conditions-generales-vente'), $content);
    }

    public function test_robots_directive_points_to_sitemap(): void
    {
        $response = $this->get('/robots.txt');

        $response->assertOk();
        $this->assertStringContainsString('Sitemap: '.url('/sitemap.xml'), $response->getContent());
    }

    public function test_product_page_has_json_ld_without_offer_while_price_is_pending(): void
    {
        $response = $this->get('/produits/diabliss-500g');

        $response->assertOk();

        $html = $response->getContent();
        $this->assertStringContainsString('"@type":"Product"', $html);
        $this->assertStringNotContainsString('"@type":"Offer"', $html);
        $response->assertSee('<link rel="canonical"', false);
    }

    public function test_draft_terms_page_is_noindexed_and_not_linked_in_footer(): void
    {
        $terms = $this->get('/conditions-generales-vente');
        $terms->assertOk();
        $terms->assertSee('noindex', false);

        $home = $this->get('/');
        $home->assertDontSee(route('legal.terms'), false);
    }
}
