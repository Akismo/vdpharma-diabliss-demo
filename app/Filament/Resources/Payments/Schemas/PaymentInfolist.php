<?php

namespace App\Filament\Resources\Payments\Schemas;

use App\Filament\Resources\OrderLeads\OrderLeadResource;
use App\Models\OrderLead;
use App\Models\Payment;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PaymentInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Paiement')
                    ->columns(3)
                    ->schema([
                        TextEntry::make('order_reference')
                            ->label('Référence commande')
                            ->weight('bold')
                            ->copyable(),
                        TextEntry::make('status')
                            ->label('Statut du paiement')
                            ->badge()
                            ->formatStateUsing(fn (string $state) => Payment::statusLabel($state))
                            ->color(fn (string $state) => Payment::statusColor($state)),
                        TextEntry::make('environment')
                            ->label('Environnement')
                            ->badge()
                            ->formatStateUsing(fn (string $state) => $state === 'live' ? 'Production' : 'Sandbox (test)')
                            ->color(fn (string $state) => $state === 'live' ? 'success' : 'gray'),
                        TextEntry::make('amount')
                            ->label('Montant de la commande')
                            ->formatStateUsing(fn (Payment $record) => $record->formatted_amount),
                        TextEntry::make('description')
                            ->label('Libellé')
                            ->columnSpan(2),
                        TextEntry::make('created_at')
                            ->label('Créé le')
                            ->dateTime('d/m/Y à H:i'),
                        TextEntry::make('paid_at')
                            ->label('Payé le')
                            ->dateTime('d/m/Y à H:i')
                            ->placeholder('—'),
                        TextEntry::make('failed_at')
                            ->label('Échec / annulation le')
                            ->dateTime('d/m/Y à H:i')
                            ->placeholder('—'),
                        TextEntry::make('last_verified_at')
                            ->label('Dernière vérification')
                            ->dateTime('d/m/Y à H:i')
                            ->placeholder('—'),
                        TextEntry::make('last_webhook_at')
                            ->label('Dernier webhook reçu')
                            ->dateTime('d/m/Y à H:i')
                            ->placeholder('—'),
                        TextEntry::make('last_error')
                            ->label('Dernière erreur technique')
                            ->placeholder('Aucune')
                            ->columnSpanFull()
                            ->color('danger'),
                    ]),

                Section::make('Client')
                    ->columns(3)
                    ->schema([
                        TextEntry::make('customer_name')
                            ->label('Nom'),
                        TextEntry::make('customer_email')
                            ->label('E-mail')
                            ->copyable()
                            ->placeholder('—'),
                        TextEntry::make('customer_phone')
                            ->label('Téléphone')
                            ->copyable()
                            ->placeholder('—'),
                        TextEntry::make('country')
                            ->label('Pays'),
                        TextEntry::make('payer_msisdn')
                            ->label('Numéro débité (SasPay)')
                            ->placeholder('—'),
                    ]),

                Section::make('Transaction SasPay')
                    ->columns(3)
                    ->schema([
                        TextEntry::make('checkout_session_id')
                            ->label('Session de checkout')
                            ->copyable()
                            ->placeholder('—'),
                        TextEntry::make('provider_status')
                            ->label('Statut session (SasPay)')
                            ->placeholder('—'),
                        TextEntry::make('attempts')
                            ->label('Tentatives d’initiation'),
                        TextEntry::make('transaction_id')
                            ->label('ID transaction')
                            ->copyable()
                            ->placeholder('—'),
                        TextEntry::make('transaction_reference')
                            ->label('Référence transaction')
                            ->copyable()
                            ->placeholder('—'),
                        TextEntry::make('transaction_status')
                            ->label('Statut transaction')
                            ->placeholder('—'),
                        TextEntry::make('network')
                            ->label('Réseau')
                            ->placeholder('—'),
                        TextEntry::make('net_amount')
                            ->label('Montant net')
                            ->placeholder('—'),
                        TextEntry::make('charged_amount')
                            ->label('Montant débité au client')
                            ->placeholder('—'),
                        TextEntry::make('fees_amount')
                            ->label('Frais')
                            ->placeholder('—'),
                        TextEntry::make('checkout_url')
                            ->label('URL de paiement hébergée')
                            ->placeholder('—')
                            ->url(fn (Payment $record) => $record->checkout_url ?: null, true)
                            ->limit(60)
                            ->columnSpan(2),
                    ]),

                Section::make('Demande de commande liée')
                    ->columns(3)
                    ->visible(fn (Payment $record) => $record->orderLead !== null)
                    ->schema([
                        TextEntry::make('orderLead.reference')
                            ->label('Référence')
                            ->url(fn (Payment $record) => $record->orderLead
                                ? OrderLeadResource::getUrl('edit', ['record' => $record->orderLead])
                                : null)
                            ->weight('bold'),
                        TextEntry::make('orderLead.status')
                            ->label('Statut de la demande')
                            ->badge()
                            ->formatStateUsing(fn (string $state) => OrderLead::statusOptions()[$state] ?? $state)
                            ->color(fn (string $state) => match ($state) {
                                OrderLead::STATUS_NEW => 'warning',
                                OrderLead::STATUS_CONTACTED => 'info',
                                OrderLead::STATUS_CONVERTED => 'success',
                                default => 'gray',
                            }),
                        TextEntry::make('orderLead.product.name')
                            ->label('Produit')
                            ->placeholder('—'),
                        TextEntry::make('orderLead.quantity')
                            ->label('Quantité'),
                        TextEntry::make('orderLead.customer_name')
                            ->label('Client'),
                        TextEntry::make('orderLead.phone')
                            ->label('Téléphone'),
                    ]),
            ]);
    }
}
