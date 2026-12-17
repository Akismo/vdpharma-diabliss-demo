<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PublicPagesTest extends TestCase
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

    public static function pageProvider(): array
    {
        return [
            'accueil' => ['/', 'Diabliss'],
            'produits' => ['/produits', 'Diabliss'],
            'diabliss 500g' => ['/produits/diabliss-500g', 'Diabliss 500 g'],
            'diabliss 200g' => ['/produits/diabliss-200g', 'Diabliss 200 g'],
            'composition' => ['/composition', 'Sucre de canne'],
            'utilisation' => ['/utilisation', 'portion'],
            'à propos' => ['/a-propos', 'Vert Distribution'],
            'faq' => ['/faq', 'Questions'],
            'recettes' => ['/recettes', 'recettes'],
            'recette' => ['/recettes/infusion-gingembre-cannelle', 'Infusion'],
            'contact' => ['/contact', 'Contact'],
            'mentions légales' => ['/mentions-legales', 'Mentions'],
            'confidentialité' => ['/politique-confidentialite', 'confidentialité'],
            'CGV (brouillon, contenu masqué)' => ['/conditions-generales-vente', 'Conditions'],
        ];
    }

    #[DataProvider('pageProvider')]
    public function test_public_pages_render(string $uri, string $expected): void
    {
        $response = $this->get($uri);

        $response->assertOk();
        $response->assertSee($expected, false);
    }

    public function test_product_pages_display_mandatory_warning_and_pending_price(): void
    {
        foreach (['/produits/diabliss-500g', '/produits/diabliss-200g'] as $uri) {
            $response = $this->get($uri);

            $response->assertOk();
            $response->assertSee('Diabliss est un produit alimentaire et ne remplace pas un traitement médical.');
            $response->assertSee('Prix à confirmer');
        }
    }

    public function test_pages_do_not_contain_prohibited_claims(): void
    {
        $forbidden = [
            'zéro sucre',
            'zero sucre',
            'sans calories',
            'guérit le diabète',
            'prévient le diabète',
            'remplace l’insuline',
            'remplace l\'insuline',
            'sans effet secondaire',
        ];

        foreach (['/', '/produits', '/produits/diabliss-500g', '/produits/diabliss-200g', '/composition', '/utilisation', '/faq'] as $uri) {
            $html = mb_strtolower(strip_tags($this->get($uri)->getContent()));

            foreach ($forbidden as $phrase) {
                $this->assertStringNotContainsString($phrase, $html, "La page {$uri} contient une allégation interdite : {$phrase}");
            }
        }
    }

    public function test_3d_viewer_is_hidden_when_no_model_is_validated(): void
    {
        $response = $this->get('/produits/diabliss-500g');

        $response->assertOk();
        $response->assertDontSee('data-viewer3d', false);
    }

    public function test_unknown_product_returns_404(): void
    {
        $this->get('/produits/inexistant')->assertNotFound();
    }

    public function test_envoyer_la_demande_and_commander_sur_whatsapp_buttons_are_removed_from_public_pages(): void
    {
        foreach (['/', '/produits', '/produits/diabliss-500g', '/produits/diabliss-200g', '/contact'] as $uri) {
            $response = $this->get($uri);

            $response->assertOk();
            $response->assertDontSee('Envoyer la demande');
            $response->assertDontSee('Commander sur WhatsApp');
        }
    }

    public function test_public_pages_do_not_offer_whatsapp_contact_before_payment(): void
    {
        foreach (['/', '/produits', '/produits/diabliss-500g', '/produits/diabliss-200g', '/composition', '/utilisation', '/a-propos', '/faq', '/contact'] as $uri) {
            $response = $this->get($uri);

            $response->assertOk();
            $response->assertDontSee('https://wa.me/', false);
            $response->assertDontSee('WhatsApp');
        }
    }
}
