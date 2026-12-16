<?php

namespace App\Http\Controllers;

use App\Models\Page;
use Illuminate\View\View;

class LegalController extends Controller
{
    public function mentions(): View
    {
        return $this->render('mentions-legales', 'Mentions légales');
    }

    public function privacy(): View
    {
        return $this->render('politique-confidentialite', 'Politique de confidentialité');
    }

    public function terms(): View
    {
        return $this->render('conditions-generales-vente', 'Conditions générales de vente');
    }

    private function render(string $slug, string $fallbackTitle): View
    {
        $page = Page::query()->where('slug', $slug)->first();

        return view('pages.legal', [
            'page' => $page,
            'title' => $page?->title ?: $fallbackTitle,
            'slug' => $slug,
        ]);
    }
}
