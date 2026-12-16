<?php

namespace App\Filament\Widgets;

use App\Models\ContactMessage;
use App\Models\OrderLead;
use App\Models\Payment;
use App\Models\Product;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    public static function canView(): bool
    {
        $user = auth()->user();

        return $user !== null && $user->canAny(['orders.view', 'products.view', 'content.view']);
    }

    protected function getStats(): array
    {
        $user = auth()->user();

        $stats = [];

        if ($user->can('orders.view')) {
            $newLeads = OrderLead::query()->where('status', OrderLead::STATUS_NEW)->count();
            $totalLeads = OrderLead::query()->count();
            $newMessages = ContactMessage::query()->where('status', ContactMessage::STATUS_NEW)->count();
            $latestLead = OrderLead::query()->latest()->first();

            $stats[] = Stat::make('Nouvelles demandes', (string) $newLeads)
                ->description($totalLeads.' demande(s) au total')
                ->descriptionIcon(Heroicon::OutlinedShoppingBag)
                ->color($newLeads > 0 ? 'warning' : 'success');

            $stats[] = Stat::make('Messages de contact à traiter', (string) $newMessages)
                ->description('Messages non lus')
                ->descriptionIcon(Heroicon::OutlinedEnvelope)
                ->color($newMessages > 0 ? 'warning' : 'success');

            if ($latestLead) {
                $stats[] = Stat::make('Dernière demande', $latestLead->created_at?->diffForHumans() ?? '—')
                    ->description($latestLead->reference.' · '.$latestLead->customer_name)
                    ->descriptionIcon(Heroicon::OutlinedClock);
            }
        }

        if ($user->can('payments.view')) {
            $paidPayments = Payment::query()->where('status', Payment::STATUS_PAID)->count();
            $paidTotal = (int) Payment::query()->where('status', Payment::STATUS_PAID)->sum('amount');
            $pendingPayments = Payment::query()->where('status', Payment::STATUS_PENDING)->count();

            $stats[] = Stat::make('Paiements en ligne confirmés', number_format($paidTotal, 0, ',', ' ').' '.config('saspay.currency', 'XOF'))
                ->description($paidPayments.' paiement(s) confirmé(s) · '.$pendingPayments.' en attente')
                ->descriptionIcon(Heroicon::OutlinedCreditCard)
                ->color($pendingPayments > 0 ? 'warning' : 'success');
        }

        if ($user->can('products.view')) {
            $published = Product::query()->where('is_published', true)->count();
            $pendingPrices = Product::query()->where('price_status', Product::PRICE_PENDING)->count();

            $stats[] = Stat::make('Produits publiés', (string) $published)
                ->description(Product::query()->count().' produit(s) en base')
                ->descriptionIcon(Heroicon::OutlinedCube)
                ->color('success');

            $stats[] = Stat::make('Prix à confirmer', (string) $pendingPrices)
                ->description('Produits sans prix public validé')
                ->descriptionIcon(Heroicon::OutlinedTag)
                ->color($pendingPrices > 0 ? 'warning' : 'success');
        }

        return $stats;
    }
}
