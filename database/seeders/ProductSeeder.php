<?php

namespace Database\Seeders;

use App\Models\Ingredient;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $ingredientIds = Ingredient::query()->pluck('id', 'slug');

        $fiveHundred = Product::query()->updateOrCreate(
            ['slug' => 'diabliss-500g'],
            [
                'name' => 'Diabliss 500 g',
                'subtitle' => 'Sucre de canne aux extraits de plantes — sachet refermable',
                'short_description' => 'Un sucre de canne associé à huit extraits de plantes, présenté en sachet refermable de 500 g. Une portion correspond à 4 g, soit environ une cuillère à café.',
                'description' => "Diabliss est une préparation à base de sucre de canne et d'extraits de plantes. Le sachet refermable de 500 g contient environ 125 portions de 4 g.\n\nLa liste d'ingrédients figurant sur l'emballage est la suivante : sucre de canne, fenugrec, cannelle, poivre noir, amla, curcuma, grenade et gingembre. Le produit est fabriqué en Inde et conditionné en sachet refermable.\n\nDiabliss est un produit alimentaire. Il ne remplace ni un aliment, ni un traitement médical, et ne dispense pas d'une alimentation équilibrée.",
                'usage_notes' => "Utiliser une portion de 4 g (environ une cuillère à café) selon les indications de l'emballage. À consommer dans le cadre d'une alimentation variée et équilibrée.",
                'composition_summary' => 'Sucre de canne, fenugrec, cannelle, poivre noir, amla, curcuma, grenade, gingembre.',
                'net_weight_grams' => 500,
                'packaging_type' => 'pouch',
                'packaging_label' => 'Sachet refermable',
                'units_per_pack' => null,
                'unit_weight_grams' => null,
                'price_amount' => null,
                'currency' => 'XOF',
                'price_status' => Product::PRICE_PENDING,
                'availability_status' => Product::AVAILABILITY_ON_REQUEST,
                'origin' => 'Inde',
                'nutrition_source_note' => 'Valeurs relevées sur la face arrière du sachet de 500 g fourni : 1570 kJ / 375 kcal pour 100 g et 63 kJ / 15 kcal pour une portion de 4 g.',
                'meta_title' => 'Diabliss 500 g à Abidjan — sucre de canne aux extraits de plantes | VD Pharma',
                'meta_description' => 'Diabliss 500 g, sucre de canne aux extraits de plantes, distribué à Abidjan par Vert Distribution SARL.U. Composition, tableau nutritionnel et paiement en ligne sécurisé via SasPay.',
                'is_published' => true,
                'is_featured' => true,
                'sort_order' => 1,
                'model_3d_status' => Product::MODEL_NONE,
                'viewer_enabled' => false,
            ]
        );

        $twoHundred = Product::query()->updateOrCreate(
            ['slug' => 'diabliss-200g'],
            [
                'name' => 'Diabliss 200 g',
                'subtitle' => 'Boîte de 40 sachets de 5 g',
                'short_description' => 'La même préparation Diabliss en boîte de 200 g, composée de 40 sachets individuels de 5 g. Un format pratique à emporter.',
                'description' => "Diabliss 200 g se présente en boîte contenant 40 sachets individuels de 5 g, soit 200 g au total. La composition annoncée sur l'emballage reprend les huit ingrédients du format 500 g : sucre de canne, fenugrec, cannelle, poivre noir, amla, curcuma, grenade et gingembre.\n\nLe format individuel permet d'emporter une portion déjà dosée, sans avoir à mesurer.\n\nLes informations nutritionnelles propres à ce format seront publiées dès réception de la face arrière de l'emballage. Diabliss est un produit alimentaire et ne remplace pas un traitement médical.",
                'usage_notes' => "Un sachet correspond à une portion de 5 g. À consommer dans le cadre d'une alimentation variée et équilibrée.",
                'composition_summary' => 'Sucre de canne, fenugrec, cannelle, poivre noir, amla, curcuma, grenade, gingembre.',
                'net_weight_grams' => 200,
                'packaging_type' => 'box',
                'packaging_label' => 'Boîte de 40 sachets',
                'units_per_pack' => 40,
                'unit_weight_grams' => 5,
                'price_amount' => null,
                'currency' => 'XOF',
                'price_status' => Product::PRICE_PENDING,
                'availability_status' => Product::AVAILABILITY_ON_REQUEST,
                'origin' => 'Inde',
                'nutrition_source_note' => "La face arrière de la boîte de 200 g n'a pas été fournie. Aucune valeur nutritionnelle n'est affichée pour ce format tant que l'étiquette n'a pas été vérifiée.",
                'meta_title' => 'Diabliss 200 g — boîte de 40 sachets | VD Pharma Abidjan',
                'meta_description' => 'Diabliss 200 g en boîte de 40 sachets de 5 g, distribué à Abidjan par Vert Distribution SARL.U. Paiement en ligne sécurisé via SasPay, prix confirmé avant livraison.',
                'is_published' => true,
                'is_featured' => true,
                'sort_order' => 2,
                'model_3d_status' => Product::MODEL_NONE,
                'viewer_enabled' => false,
            ]
        );

        $ingredientOrder = [
            'sucre-de-canne' => 1,
            'fenugrec' => 2,
            'cannelle' => 3,
            'poivre-noir' => 4,
            'amla' => 5,
            'curcuma' => 6,
            'grenade' => 7,
            'gingembre' => 8,
        ];

        foreach ([$fiveHundred, $twoHundred] as $product) {
            $product->ingredients()->sync(
                collect($ingredientOrder)
                    ->filter(fn ($order, $slug) => isset($ingredientIds[$slug]))
                    ->mapWithKeys(fn ($order, $slug) => [$ingredientIds[$slug] => ['sort_order' => $order]])
                    ->all()
            );

            $product->images()->delete();
        }

        $fiveHundred->images()->createMany([
            [
                'path' => 'images/products/diabliss-500g-front-800.webp',
                'alt_text' => 'Sachet Diabliss 500 g, face avant',
                'view_type' => 'front',
                'is_primary' => true,
                'sort_order' => 1,
            ],
            [
                'path' => 'images/products/diabliss-500g-rear-800.webp',
                'alt_text' => 'Face arrière du sachet Diabliss 500 g avec tableau nutritionnel',
                'view_type' => 'back',
                'is_primary' => false,
                'sort_order' => 2,
            ],
            [
                'path' => 'images/products/diabliss-lifestyle-ingredients-800.webp',
                'alt_text' => 'Diabliss et ingrédients : grenade, curcuma, gingembre et épices',
                'view_type' => 'lifestyle',
                'is_primary' => false,
                'sort_order' => 3,
            ],
        ]);

        $twoHundred->images()->createMany([
            [
                'path' => 'images/products/diabliss-200g-composition-800.webp',
                'alt_text' => 'Boîte Diabliss 200 g et sachets individuels de 5 g',
                'view_type' => 'front',
                'is_primary' => true,
                'sort_order' => 1,
            ],
        ]);

        if ($fiveHundred->nutritionFacts()->doesntExist()) {
            $fiveHundred->nutritionFacts()->createMany([
                ['label' => 'Énergie', 'value_per_100' => '1570 kJ / 375 kcal', 'value_per_portion' => '63 kJ / 15 kcal', 'sort_order' => 1],
                ['label' => 'Matières grasses', 'value_per_100' => '0 g', 'value_per_portion' => '0 g', 'sort_order' => 2],
                ['label' => 'Glucides', 'value_per_100' => '100 g', 'value_per_portion' => '4 g', 'sort_order' => 3],
                ['label' => 'dont sucres', 'value_per_100' => '100 g', 'value_per_portion' => '4 g', 'sort_order' => 4],
                ['label' => 'Protéines', 'value_per_100' => '0 g', 'value_per_portion' => '0 g', 'sort_order' => 5],
                ['label' => 'Sel', 'value_per_100' => '0 g', 'value_per_portion' => '0 g', 'sort_order' => 6],
            ]);
        }
    }
}
