<?php

namespace App\Console\Commands;

use App\Models\Product;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Schema;

/**
 * Utilisée au démarrage du conteneur de démonstration : peuple la base
 * (rôles, contenus, paramètres, compte administrateur) uniquement si elle est
 * vide, afin de ne pas écraser les modifications faites depuis l'administration
 * lors d'un redémarrage.
 */
class SeedIfEmptyCommand extends Command
{
    protected $signature = 'demo:seed-if-empty';

    protected $description = 'Peuple la base de démonstration si elle ne contient encore aucun contenu';

    public function handle(): int
    {
        if (! Schema::hasTable('products')) {
            $this->warn('Table products absente : lancez d’abord php artisan migrate --force.');

            return self::FAILURE;
        }

        if (Product::query()->exists() && User::query()->exists()) {
            $this->info('Base déjà initialisée : aucun seed nécessaire.');

            return self::SUCCESS;
        }

        $this->info('Initialisation des contenus de démonstration…');
        $this->call('db:seed', ['--force' => true]);

        return self::SUCCESS;
    }
}
