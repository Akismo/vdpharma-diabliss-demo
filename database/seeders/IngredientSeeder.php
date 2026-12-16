<?php

namespace Database\Seeders;

use App\Models\Ingredient;
use Illuminate\Database\Seeder;

class IngredientSeeder extends Seeder
{
    public function run(): void
    {
        $ingredients = [
            [
                'slug' => 'sucre-de-canne',
                'name' => 'Sucre de canne',
                'description' => 'Base de la préparation : un sucre de canne, présent en premier dans la liste d’ingrédients de l’emballage.',
                'image_path' => null,
                'sort_order' => 1,
            ],
            [
                'slug' => 'fenugrec',
                'name' => 'Fenugrec',
                'description' => 'Graines de fenugrec (Trigonella foenum-graecum), utilisées traditionnellement dans de nombreuses préparations.',
                'image_path' => 'images/ingredients/fenugrec.webp',
                'sort_order' => 2,
            ],
            [
                'slug' => 'cannelle',
                'name' => 'Cannelle',
                'description' => 'Écorce parfumée de cannelle, appréciée pour son arôme chaleureux et sa présence dans les infusions.',
                'image_path' => 'images/ingredients/cannelle.webp',
                'sort_order' => 3,
            ],
            [
                'slug' => 'poivre-noir',
                'name' => 'Poivre noir',
                'description' => 'Baies de poivre noir moulues, qui apportent une note poivrée à la préparation.',
                'image_path' => 'images/ingredients/poivre-noir.webp',
                'sort_order' => 4,
            ],
            [
                'slug' => 'amla',
                'name' => 'Amla',
                'description' => 'Amla (groseille indienne, Phyllanthus emblica), fruit cité dans la liste d’ingrédients de l’emballage.',
                'image_path' => null,
                'sort_order' => 5,
            ],
            [
                'slug' => 'curcuma',
                'name' => 'Curcuma',
                'description' => 'Racine de curcuma, connue pour sa couleur dorée et son usage culinaire courant.',
                'image_path' => 'images/ingredients/curcuma.webp',
                'sort_order' => 6,
            ],
            [
                'slug' => 'grenade',
                'name' => 'Grenade',
                'description' => 'Graines de grenade, fruit dont la saveur acidulée accompagne les mélanges d’épices.',
                'image_path' => 'images/ingredients/grenade.webp',
                'sort_order' => 7,
            ],
            [
                'slug' => 'gingembre',
                'name' => 'Gingembre',
                'description' => 'Rhizome de gingembre, utilisé pour son goût relevé dans les boissons et les préparations culinaires.',
                'image_path' => 'images/ingredients/gingembre.webp',
                'sort_order' => 8,
            ],
        ];

        foreach ($ingredients as $ingredient) {
            Ingredient::query()->updateOrCreate(
                ['slug' => $ingredient['slug']],
                $ingredient + ['is_confirmed' => true]
            );
        }
    }
}
