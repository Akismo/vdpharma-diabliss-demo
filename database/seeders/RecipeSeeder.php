<?php

namespace Database\Seeders;

use App\Models\Recipe;
use Illuminate\Database\Seeder;

class RecipeSeeder extends Seeder
{
    public function run(): void
    {
        $recipes = [
            [
                'slug' => 'infusion-gingembre-cannelle',
                'title' => 'Infusion gingembre et cannelle',
                'excerpt' => 'Une boisson chaude simple, préparée avec du gingembre frais, une écorce de cannelle et une portion de Diabliss.',
                'duration_label' => '10 minutes',
                'image_path' => 'images/ingredients/gingembre.webp',
                'body' => <<<'TEXT'
Faites chauffer 250 ml d’eau sans la porter à ébullition.

Ajoutez trois fines lamelles de gingembre frais et un petit morceau d’écorce de cannelle. Laissez infuser cinq minutes à couvert.

Retirez le gingembre et la cannelle, puis ajoutez une portion de 4 g de Diabliss (environ une cuillère à café). Remuez jusqu’à dissolution.

Servez tiède. Si vous suivez votre apport en glucides, comptez les 4 g de glucides apportés par la portion de Diabliss.
TEXT,
                'sort_order' => 1,
            ],
            [
                'slug' => 'yaourt-fruits-diabliss',
                'title' => 'Yaourt nature, fruits et Diabliss',
                'excerpt' => 'Un bol de yaourt nature agrémenté de fruits frais de saison et d’une portion de Diabliss.',
                'duration_label' => '5 minutes',
                'image_path' => 'images/ingredients/grenade.webp',
                'body' => <<<'TEXT'
Versez un pot de yaourt nature dans un bol.

Ajoutez des fruits frais coupés en dés : mangue, papaye ou grains de grenade selon la saison.

Saupoudrez une portion de 4 g de Diabliss et mélangez délicatement.

À consommer immédiatement. Les fruits et le yaourt apportent eux aussi des glucides : tenez-en compte dans votre alimentation.
TEXT,
                'sort_order' => 2,
            ],
            [
                'slug' => 'bouillie-de-mil',
                'title' => 'Bouillie de mil légère',
                'excerpt' => 'Une bouillie de mil onctueuse, sucrée avec une portion de Diabliss et parfumée à la cannelle.',
                'duration_label' => '15 minutes',
                'image_path' => 'images/ingredients/cannelle.webp',
                'body' => <<<'TEXT'
Délayez 40 g de farine de mil dans un peu d’eau froide pour éviter les grumeaux.

Portez 300 ml d’eau à frémissement, versez le mélange et remuez régulièrement pendant huit à dix minutes.

Hors du feu, ajoutez une portion de 4 g de Diabliss et une pincée de cannelle. Mélangez.

Servez tiède. La bouillie de mil apporte des glucides en plus de ceux de la portion de Diabliss.
TEXT,
                'sort_order' => 3,
            ],
        ];

        foreach ($recipes as $recipe) {
            Recipe::query()->updateOrCreate(
                ['slug' => $recipe['slug']],
                $recipe + ['is_published' => true, 'published_at' => now()]
            );
        }
    }
}
