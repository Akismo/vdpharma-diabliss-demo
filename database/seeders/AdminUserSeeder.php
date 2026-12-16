<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * Crée le premier compte administrateur.
 *
 * Aucun identifiant n'est codé en dur : renseignez ADMIN_EMAIL et
 * ADMIN_PASSWORD dans le fichier .env avant d'exécuter le seeder. Si le mot de
 * passe est absent, un mot de passe aléatoire est généré et affiché une seule
 * fois dans la console.
 */
class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = config('vdpharma.admin.email') ?: env('ADMIN_EMAIL');

        if (blank($email)) {
            $this->command?->warn(
                'ADMIN_EMAIL n’est pas défini : aucun administrateur n’a été créé. '
                .'Renseignez ADMIN_EMAIL et ADMIN_PASSWORD dans .env puis relancez le seeder.'
            );

            return;
        }

        $password = config('vdpharma.admin.password');
        $generated = false;

        if (blank($password)) {
            $password = Str::password(18, symbols: false);
            $generated = true;
        }

        $user = User::query()->updateOrCreate(
            ['email' => $email],
            [
                'name' => config('vdpharma.admin.name', 'Administrateur VD Pharma'),
                'password' => Hash::make($password),
            ]
        );

        $user->syncRoles(['admin']);

        $this->command?->info('Administrateur prêt : '.$email);

        if ($generated) {
            $this->command?->warn('Mot de passe généré (à conserver puis à changer) : '.$password);
        }
    }
}
