<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            SiteSettingSeeder::class,
            IngredientSeeder::class,
            ProductSeeder::class,
            FaqSeeder::class,
            PageSeeder::class,
            RecipeSeeder::class,
            AdminUserSeeder::class,
        ]);
    }
}
