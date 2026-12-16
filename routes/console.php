<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Filet de sécurité SasPay : revérifie les paiements en ligne en attente
// (nécessite que `php artisan schedule:run` soit exécuté chaque minute en cron).
Schedule::command('payments:verify-pending')
    ->everyFiveMinutes()
    ->withoutOverlapping();
