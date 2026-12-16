<?php

namespace App\Filament\Resources\OrderLeads\Tables;

use App\Models\OrderLead;
use App\Models\Payment;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class OrderLeadsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('reference')
                    ->label('Référence')
                    ->searchable()
                    ->sortable()
                    ->copyable(),
                TextColumn::make('customer_name')
                    ->label('Client')
                    ->searchable()
                    ->description(fn (OrderLead $record) => $record->phone),
                TextColumn::make('product.name')
                    ->label('Produit')
                    ->placeholder('—')
                    ->toggleable(),
                TextColumn::make('quantity')
                    ->label('Qté')
                    ->alignCenter(),
                TextColumn::make('commune')
                    ->label('Commune')
                    ->placeholder('—')
                    ->toggleable(),
                TextColumn::make('status')
                    ->label('Statut')
                    ->badge()
                    ->formatStateUsing(fn (string $state) => OrderLead::statusOptions()[$state] ?? $state)
                    ->color(fn (string $state) => match ($state) {
                        OrderLead::STATUS_NEW => 'warning',
                        OrderLead::STATUS_CONTACTED => 'info',
                        OrderLead::STATUS_CONVERTED => 'success',
                        default => 'gray',
                    }),
                TextColumn::make('payment.status')
                    ->label('Paiement')
                    ->badge()
                    ->placeholder('—')
                    ->formatStateUsing(fn (?string $state) => Payment::statusLabel($state))
                    ->color(fn (?string $state) => Payment::statusColor($state))
                    ->description(fn (OrderLead $record) => $record->payment?->formatted_amount),
                TextColumn::make('created_at')
                    ->label('Reçue le')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Statut')
                    ->options(OrderLead::statusOptions()),
                SelectFilter::make('product_id')
                    ->label('Produit')
                    ->relationship('product', 'name'),
                SelectFilter::make('source')
                    ->label('Origine')
                    ->options([
                        'form' => 'Formulaire du site',
                        'whatsapp' => 'WhatsApp',
                        'phone' => 'Téléphone',
                        'catalogue' => 'Catalogue',
                        'product_page' => 'Fiche produit',
                        'online_payment' => 'Paiement en ligne',
                    ]),
                SelectFilter::make('payment_status')
                    ->label('Paiement en ligne')
                    ->options([
                        'none' => 'Aucun paiement en ligne',
                        Payment::STATUS_PENDING => 'En attente',
                        Payment::STATUS_PAID => 'Payé',
                        Payment::STATUS_FAILED => 'Échoué',
                        Payment::STATUS_CANCELLED => 'Annulé',
                        Payment::STATUS_EXPIRED => 'Expiré',
                        Payment::STATUS_INIT_FAILED => 'Non initié',
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        $value = $data['value'] ?? null;

                        if (blank($value)) {
                            return $query;
                        }

                        if ($value === 'none') {
                            return $query->whereDoesntHave('payment');
                        }

                        return $query->whereHas('payment', fn (Builder $paymentQuery) => $paymentQuery->where('status', $value));
                    }),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                Action::make('markContacted')
                    ->label('Marquer contactée')
                    ->icon('heroicon-o-phone')
                    ->color('info')
                    ->visible(fn (OrderLead $record) => $record->status === OrderLead::STATUS_NEW)
                    ->action(fn (OrderLead $record) => $record->update([
                        'status' => OrderLead::STATUS_CONTACTED,
                        'contacted_at' => $record->contacted_at ?? now(),
                    ]))
                    ->requiresConfirmation(),
                Action::make('whatsapp')
                    ->label('WhatsApp')
                    ->icon('heroicon-o-chat-bubble-left-right')
                    ->url(fn (OrderLead $record) => 'https://wa.me/'.preg_replace('/\D+/', '', (string) $record->phone))
                    ->openUrlInNewTab(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->headerActions([
                Action::make('exportCsv')
                    ->label('Exporter en CSV')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->action(function () {
                        $rows = OrderLead::query()
                            ->with(['product', 'payment'])
                            ->orderBy('created_at')
                            ->get();

                        $filename = 'demandes-commandes-'.now()->format('Y-m-d-His').'.csv';

                        return response()->streamDownload(function () use ($rows) {
                            $handle = fopen('php://output', 'w');

                            // BOM UTF-8 pour qu'Excel reconnaisse les accents.
                            fwrite($handle, "\xEF\xBB\xBF");

                            fputcsv($handle, [
                                'Référence', 'Date', 'Client', 'Téléphone', 'E-mail', 'Commune', 'Produit',
                                'Quantité', 'Statut', 'Origine', 'Recontact autorisé', 'Précisions', 'Notes internes',
                                'Paiement en ligne', 'Montant paiement', 'Référence transaction', 'Payé le',
                            ], ';');

                            foreach ($rows as $row) {
                                fputcsv($handle, [
                                    $row->reference,
                                    $row->created_at?->format('d/m/Y H:i'),
                                    $row->customer_name,
                                    $row->phone,
                                    $row->email,
                                    $row->commune,
                                    $row->product?->name,
                                    $row->quantity,
                                    $row->status_label,
                                    $row->source_label,
                                    $row->marketing_consent ? 'Oui' : 'Non',
                                    $row->message,
                                    $row->internal_notes,
                                    $row->payment?->status_label ?? 'Aucun',
                                    $row->payment?->formatted_amount,
                                    $row->payment?->transaction_reference ?: $row->payment?->transaction_id,
                                    $row->payment?->paid_at?->format('d/m/Y H:i'),
                                ], ';');
                            }

                            fclose($handle);
                        }, $filename, [
                            'Content-Type' => 'text/csv; charset=UTF-8',
                        ]);
                    }),
            ]);
    }
}
