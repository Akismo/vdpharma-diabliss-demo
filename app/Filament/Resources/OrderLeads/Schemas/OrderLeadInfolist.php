<?php

namespace App\Filament\Resources\OrderLeads\Schemas;

use App\Filament\Resources\Payments\PaymentResource;
use App\Models\OrderLead;
use App\Models\Payment;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class OrderLeadInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Demande')
                    ->columns(3)
                    ->schema([
                        TextEntry::make('reference')
                            ->label('Référence')
                            ->weight('bold')
                            ->copyable(),
                        TextEntry::make('created_at')
                            ->label('Reçue le')
                            ->dateTime('d/m/Y à H:i'),
                        TextEntry::make('status')
                            ->label('Statut')
                            ->badge()
                            ->formatStateUsing(fn (string $state) => OrderLead::statusOptions()[$state] ?? $state)
                            ->color(fn (string $state) => match ($state) {
                                OrderLead::STATUS_NEW => 'warning',
                                OrderLead::STATUS_CONTACTED => 'info',
                                OrderLead::STATUS_CONVERTED => 'success',
                                default => 'gray',
                            }),
                        TextEntry::make('product.name')
                            ->label('Produit'),
                        TextEntry::make('quantity')
                            ->label('Quantité'),
                        TextEntry::make('source_label')
                            ->label('Origine'),
                    ]),

                Section::make('Client')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('customer_name')
                            ->label('Nom'),
                        TextEntry::make('phone')
                            ->label('Téléphone / WhatsApp')
                            ->copyable()
                            ->url(fn (OrderLead $record) => 'https://wa.me/'.preg_replace('/\D+/', '', (string) $record->phone), true),
                        TextEntry::make('email')
                            ->label('E-mail')
                            ->placeholder('Non renseigné')
                            ->copyable(),
                        TextEntry::make('commune')
                            ->label('Commune')
                            ->placeholder('Non précisée'),
                        TextEntry::make('contacted_at')
                            ->label('Premier contact')
                            ->dateTime('d/m/Y à H:i')
                            ->placeholder('Pas encore contacté'),
                        TextEntry::make('message')
                            ->label('Précisions du client')
                            ->placeholder('Aucune précision')
                            ->columnSpanFull(),
                    ]),

                Section::make('Paiement en ligne (SasPay)')
                    ->columns(3)
                    ->visible(fn (OrderLead $record) => $record->payment !== null)
                    ->schema([
                        TextEntry::make('payment.status')
                            ->label('Statut du paiement')
                            ->badge()
                            ->formatStateUsing(fn (?string $state) => $state ? Payment::statusLabel($state) : '—')
                            ->color(fn (?string $state) => Payment::statusColor($state)),
                        TextEntry::make('payment.amount')
                            ->label('Montant')
                            ->formatStateUsing(fn ($state, OrderLead $record) => $record->payment?->formatted_amount ?? '—'),
                        TextEntry::make('payment.environment')
                            ->label('Environnement')
                            ->formatStateUsing(fn (?string $state) => $state === 'live' ? 'Production' : 'Sandbox (test)'),
                        TextEntry::make('payment.transaction_reference')
                            ->label('Référence transaction SasPay')
                            ->placeholder('—')
                            ->copyable(),
                        TextEntry::make('payment.transaction_id')
                            ->label('ID transaction SasPay')
                            ->placeholder('—')
                            ->copyable(),
                        TextEntry::make('payment.paid_at')
                            ->label('Payé le')
                            ->dateTime('d/m/Y à H:i')
                            ->placeholder('—'),
                        TextEntry::make('payment.net_amount')
                            ->label('Montant net encaissé')
                            ->placeholder('—'),
                        TextEntry::make('payment.charged_amount')
                            ->label('Montant débité au client')
                            ->placeholder('—'),
                        TextEntry::make('payment.network')
                            ->label('Réseau')
                            ->placeholder('—'),
                        TextEntry::make('payment.last_error')
                            ->label('Dernière erreur technique')
                            ->placeholder('Aucune')
                            ->columnSpanFull(),
                        TextEntry::make('payment_url')
                            ->label('Suivi du paiement')
                            ->state(fn (OrderLead $record) => $record->payment
                                ? PaymentResource::getUrl('view', ['record' => $record->payment])
                                : null)
                            ->url(fn (OrderLead $record) => $record->payment
                                ? PaymentResource::getUrl('view', ['record' => $record->payment])
                                : null)
                            ->color('primary')
                            ->columnSpanFull(),
                    ]),

                Section::make('Suivi interne')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('marketing_consent')
                            ->label('Recontact autorisé')
                            ->formatStateUsing(fn (bool $state) => $state ? 'Oui' : 'Non'),
                        TextEntry::make('internal_notes')
                            ->label('Notes internes')
                            ->placeholder('Aucune note')
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
