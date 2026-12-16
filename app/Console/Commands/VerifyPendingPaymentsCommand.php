<?php

namespace App\Console\Commands;

use App\Models\Payment;
use App\Services\Payments\PaymentManager;
use Illuminate\Console\Command;

/**
 * Filet de sécurité : revérifie auprès de SasPay les paiements encore en
 * attente (webhook perdu, client n'ayant pas rouvert la page de retour, etc.).
 * Planifié toutes les 5 minutes dans routes/console.php.
 */
class VerifyPendingPaymentsCommand extends Command
{
    protected $signature = 'payments:verify-pending {--limit=25 : Nombre maximal de paiements à vérifier par exécution}';

    protected $description = 'Revérifie auprès de SasPay les paiements en ligne encore en attente';

    public function handle(PaymentManager $payments): int
    {
        $limit = max(1, min(100, (int) $this->option('limit')));

        $pending = Payment::query()
            ->where('status', Payment::STATUS_PENDING)
            ->whereNotNull('checkout_session_id')
            ->where('created_at', '>=', now()->subDays(7))
            ->orderBy('last_verified_at')
            ->orderBy('id')
            ->limit($limit)
            ->get();

        if ($pending->isEmpty()) {
            $this->info('Aucun paiement en attente à vérifier.');

            return self::SUCCESS;
        }

        $changed = 0;

        foreach ($pending as $payment) {
            $before = $payment->status;
            $after = $payments->refresh($payment);

            if ($after->status !== $before) {
                $changed++;
                $this->line("#{$after->id} {$after->order_reference} : {$before} → {$after->status}");
            }
        }

        $this->info($pending->count().' paiement(s) vérifié(s), '.$changed.' changement(s) de statut.');

        return self::SUCCESS;
    }
}
