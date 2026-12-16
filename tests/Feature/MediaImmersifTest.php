<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MediaImmersifTest extends TestCase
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

    public function test_home_page_shows_immersive_product_videos_personas_and_seniors(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Diabliss en mouvement');
        $response->assertSee('Diabliss au quotidien');
        $response->assertSee('media/flow/videos/diabliss-500g-packshot-3d.mp4', false);
        $response->assertSee('media/flow/videos/diabliss-200g-packshot-3d.mp4', false);
        $response->assertSee('media/flow/videos/lifestyle-woman-breakfast.mp4', false);
        $response->assertSee('media/flow/videos/lifestyle-senior-couple-tea.mp4', false);
        $response->assertSee('media/flow/videos/lifestyle-senior-grandmother-grandson.mp4', false);
        $response->assertSee('Un thé partagé, à tout âge');
        $response->assertSee('Avec les petits-enfants');
        $response->assertSee('seniors ivoiriens');
        $response->assertSee('grand-mère');
        $response->assertSee('data-flow-video-toggle', false);

        // Aucun surtitrage ni mention « IA » sur les médias.
        $response->assertDontSee('<figcaption', false);
        $response->assertDontSee('flow-badge', false);
        $response->assertDontSee('flow-ai-notice', false);
        foreach (['généré par IA', 'générés par IA', 'générées par IA', 'Illustration IA', 'Vidéo IA', 'Aperçu 3D · IA', 'personnes fictives', 'Visuels générés par IA'] as $mention) {
            $response->assertDontSee($mention);
        }
    }

    public function test_only_the_feature_video_autoplays_and_it_has_a_pause_control(): void
    {
        $html = $this->get('/')->getContent();

        $this->assertSame(1, preg_match_all('/<video[^>]*\bautoplay\b/s', $html));
        $this->assertSame(5, preg_match_all('/<video\b/', $html));
        $this->assertStringContainsString('data-flow-video-toggle', $html);
        $this->assertStringContainsString('Mettre la vidéo en pause', $html);

        foreach (['/produits/diabliss-500g', '/produits/diabliss-200g'] as $uri) {
            $productHtml = $this->get($uri)->getContent();
            $this->assertSame(0, preg_match_all('/<video[^>]*\bautoplay\b/s', $productHtml), "La page {$uri} ne doit pas lancer de vidéo automatiquement.");
            $this->assertSame(1, preg_match_all('/<video\b/', $productHtml));
            $this->assertStringContainsString('preload="none"', $productHtml);
        }
    }

    public function test_each_product_page_shows_its_own_3d_video_and_matching_stills(): void
    {
        $fiveHundred = $this->get('/produits/diabliss-500g');
        $fiveHundred->assertOk();
        $fiveHundred->assertSee('Diabliss 500 g en mouvement');
        $fiveHundred->assertSee('media/flow/videos/diabliss-500g-packshot-3d.mp4', false);
        $fiveHundred->assertSee('media/flow/posters/diabliss-500g-packshot-3d.webp', false);
        $fiveHundred->assertSee('lifestyle-woman-breakfast-b-800.webp', false);
        $fiveHundred->assertSee('lifestyle-macro-spoon-a-800.webp', false);
        $fiveHundred->assertDontSee('media/flow/videos/diabliss-200g-packshot-3d.mp4', false);
        $fiveHundred->assertDontSee('<figcaption', false);
        $fiveHundred->assertDontSee('flow-ai-notice', false);
        $fiveHundred->assertDontSee('Aperçu 3D · IA');
        $fiveHundred->assertDontSee('Visuels générés par IA');
        $fiveHundred->assertDontSee('généré par IA');

        $twoHundred = $this->get('/produits/diabliss-200g');
        $twoHundred->assertOk();
        $twoHundred->assertSee('Diabliss 200 g en mouvement');
        $twoHundred->assertSee('media/flow/videos/diabliss-200g-packshot-3d.mp4', false);
        $twoHundred->assertSee('media/flow/posters/diabliss-200g-packshot-3d.webp', false);
        $twoHundred->assertSee('lifestyle-office-break-a-800.webp', false);
        $twoHundred->assertSee('lifestyle-senior-grandmother-grandson-800.webp', false);
        $twoHundred->assertDontSee('media/flow/videos/diabliss-500g-packshot-3d.mp4', false);
        $twoHundred->assertDontSee('lifestyle-macro-spoon-a', false);
        $twoHundred->assertDontSee('<figcaption', false);
        $twoHundred->assertDontSee('flow-ai-notice', false);
        $twoHundred->assertDontSee('Aperçu 3D · IA');
        $twoHundred->assertDontSee('Visuels générés par IA');
        $twoHundred->assertDontSee('généré par IA');
    }

    public function test_all_referenced_media_files_exist_and_are_not_empty(): void
    {
        $media = config('vdpharma_media');

        $videoSlugs = [
            $media['products']['diabliss-500g']['video']['slug'],
            $media['products']['diabliss-200g']['video']['slug'],
            $media['home']['feature_video']['slug'],
        ];
        foreach ($media['home']['portrait_videos'] as $moment) {
            $videoSlugs[] = $moment['slug'];
        }

        foreach (array_unique($videoSlugs) as $slug) {
            $video = public_path('media/flow/videos/'.$slug.'.mp4');
            $poster = public_path('media/flow/posters/'.$slug.'.webp');
            $this->assertFileExists($video);
            $this->assertFileExists($poster);
            $this->assertGreaterThan(100_000, filesize($video), "Vidéo trop petite ou manquante : {$slug}");
            $this->assertGreaterThan(10_000, filesize($poster), "Poster manquant : {$slug}");
        }

        $imageNames = [];
        foreach ($media['products'] as $product) {
            foreach ($product['stills'] as $still) {
                $imageNames[] = $still['image'];
            }
        }
        foreach (['stills_wide', 'stills_portrait'] as $group) {
            foreach ($media['home'][$group] as $still) {
                $imageNames[] = $still['image'];
            }
        }

        foreach (array_unique($imageNames) as $name) {
            foreach (['-480', '-800'] as $suffix) {
                $file = public_path('media/flow/images/'.$name.$suffix.'.webp');
                $this->assertFileExists($file);
                $this->assertGreaterThan(8_000, filesize($file), "Image manquante ou trop petite : {$name}{$suffix}");
            }
        }
    }

    public function test_generated_media_captions_do_not_contain_prohibited_health_claims(): void
    {
        $forbidden = [
            'zéro sucre', 'zero sucre', 'sans sucre', 'sans calories', 'guérit', 'guerit',
            'prévient le diabète', 'remplace l’insuline', "remplace l'insuline",
            'sans effet secondaire', 'brûle les graisses', 'index glycémique',
        ];

        $html = mb_strtolower(strip_tags($this->get('/')->getContent()));
        foreach ($forbidden as $phrase) {
            $this->assertStringNotContainsString($phrase, $html, "La page d'accueil contient une allégation interdite : {$phrase}");
        }

        foreach (['/produits/diabliss-500g', '/produits/diabliss-200g'] as $uri) {
            $productHtml = mb_strtolower(strip_tags($this->get($uri)->getContent()));
            foreach ($forbidden as $phrase) {
                $this->assertStringNotContainsString($phrase, $productHtml, "La page {$uri} contient une allégation interdite : {$phrase}");
            }
        }
    }
}
