<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use Illuminate\View\View;

class RecipeController extends Controller
{
    public function index(): View
    {
        return view('pages.recipes.index', [
            'recipes' => Recipe::query()->published()->orderBy('sort_order')->get(),
        ]);
    }

    public function show(Recipe $recipe): View
    {
        abort_unless($recipe->is_published, 404);

        return view('pages.recipes.show', [
            'recipe' => $recipe,
            'recipes' => Recipe::query()
                ->published()
                ->whereKeyNot($recipe->getKey())
                ->orderBy('sort_order')
                ->limit(3)
                ->get(),
        ]);
    }
}
