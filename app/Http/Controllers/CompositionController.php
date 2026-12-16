<?php

namespace App\Http\Controllers;

use App\Models\Ingredient;
use App\Models\Product;
use Illuminate\View\View;

class CompositionController extends Controller
{
    public function __invoke(): View
    {
        return view('pages.composition', [
            'ingredients' => Ingredient::query()
                ->where('is_confirmed', true)
                ->orderBy('sort_order')
                ->get(),
            'products' => Product::query()->published()->ordered()->with(['nutritionFacts', 'images'])->get(),
        ]);
    }
}
