<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use App\Models\Ingredient;
use App\Models\Product;
use App\Models\Recipe;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        return view('pages.home', [
            'products' => Product::query()->published()->ordered()->with('primaryImage')->get(),
            'ingredients' => Ingredient::query()
                ->where('is_confirmed', true)
                ->orderBy('sort_order')
                ->get(),
            'faqs' => Faq::query()->published()->ordered()->limit(5)->get(),
            'recipe' => Recipe::query()->published()->orderBy('sort_order')->first(),
        ]);
    }
}
