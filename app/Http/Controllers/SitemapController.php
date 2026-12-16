<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\Product;
use App\Models\Recipe;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $urls = collect([
            ['loc' => route('home'), 'priority' => '1.0', 'changefreq' => 'weekly'],
            ['loc' => route('products.index'), 'priority' => '0.9', 'changefreq' => 'weekly'],
            ['loc' => route('composition'), 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['loc' => route('usage'), 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['loc' => route('about'), 'priority' => '0.6', 'changefreq' => 'yearly'],
            ['loc' => route('faq'), 'priority' => '0.6', 'changefreq' => 'monthly'],
            ['loc' => route('recipes.index'), 'priority' => '0.5', 'changefreq' => 'monthly'],
            ['loc' => route('contact'), 'priority' => '0.7', 'changefreq' => 'yearly'],
            ['loc' => route('legal.mentions'), 'priority' => '0.2', 'changefreq' => 'yearly'],
            ['loc' => route('legal.privacy'), 'priority' => '0.2', 'changefreq' => 'yearly'],
        ]);

        foreach (Product::query()->published()->ordered()->get() as $product) {
            $urls->push([
                'loc' => route('products.show', $product),
                'lastmod' => $product->updated_at?->toAtomString(),
                'priority' => '0.9',
                'changefreq' => 'monthly',
            ]);
        }

        foreach (Recipe::query()->published()->get() as $recipe) {
            $urls->push([
                'loc' => route('recipes.show', $recipe),
                'lastmod' => $recipe->updated_at?->toAtomString(),
                'priority' => '0.4',
                'changefreq' => 'monthly',
            ]);
        }

        foreach (Page::query()->published()->get() as $page) {
            if (! $page->url) {
                continue;
            }

            $urls->push([
                'loc' => $page->url,
                'lastmod' => $page->updated_at?->toAtomString(),
                'priority' => '0.3',
                'changefreq' => 'yearly',
            ]);
        }

        return response()
            ->view('seo.sitemap', ['urls' => $urls->unique('loc')->values()])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    public function robots(): Response
    {
        $lines = [
            'User-agent: *',
            'Allow: /',
            'Disallow: /admin',
            'Disallow: /commandes/recue',
            '',
            'Sitemap: '.route('sitemap'),
        ];

        return response(implode("\n", $lines), 200)
            ->header('Content-Type', 'text/plain; charset=UTF-8');
    }
}
