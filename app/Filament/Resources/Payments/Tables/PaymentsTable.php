<?php

namespace App\Filament\Resources\Payments\Tables;

use App\Models\Payment;
use App\Services\Payments\PaymentManager;
use Filament\Actions\Action;
use Filament\Actions\ViewAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class PaymentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('order_reference')
                    ->label('Référence commande')
                    ->searchable()
                    ->sortable()
                    ->copyable(),
                TextColumn::make('created_at')
                    ->label('Créé le')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
                TextColumn::make('customer_name')
                    ->label('Client')
                    ->searchable()
                    ->description(fn (Payment $record) => $record->customer_email ?: $record->customer_phone),
                TextColumn::make('description')
                    ->label('Libellé')
                    ->limit(42)
                    ->toggleable(),
                TextColumn::make('amount')
                    ->label('Montant')
                    ->formatStateUsing(fn (Payment $record) => $record->formatted_amount)
                    ->sortable(),
                TextColumn::make('status')
                    ->label('Statut')
                    ->badge()
                    ->formatStateUsing(fn (string $state) => Payment::statusLabel($state))
                    ->color(fn (string $state) => Payment::statusColor($state)),
                TextColumn::make('environment')
                    ->label('Environnement')
                    ->badge()
                    ->formatStateUsing(fn (string $state) => $state === 'live' ? 'Production' : 'Sandbox')
                    ->color(fn (string $state) => $state === 'live' ? 'success' : 'gray'),
                TextColumn::make('network')
                    ->label('Réseau')
                    ->placeholder('—')
                    ->toggleable(),
                TextColumn::make('transaction_reference')
                    ->label('Réf. transaction')
                    ->placeholder('—')
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('paid_at')
                    ->label('Payé le')
                    ->dateTime('d/m/Y H:i')
                    ->placeholder('—')
                    ->sortable()
                    ->toggleable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Statut')
                    ->options(Payment::statusOptions()),
                SelectFilter::make('environment')
                    ->label('Environnement')
                    ->options([
                        'sandbox' => 'Sandbox (test)',
                        'live' => 'Production',
                    ]),
            ])
            ->recordActions([
                ViewAction::make(),
                Action::make('verifyNow')
                    ->label('Vérifier')
                    ->icon('heroicon-o-arrow-path')
                    ->color('info')
                    ->visible(fn () => auth()->user()?->can('payments.update') ?? false)
                    ->requiresConfirmation()
                    ->modalHeading('Vérifier le paiement auprès de SasPay')
                    ->modalDescription('Le statut réel sera redemandé à SasPay. Aucun statut n’est modifié sans confirmation.')
                    ->action(function (Payment $record) {
                        $updated = app(PaymentManager::class)->refresh($record);

                        Notification::make()
                            ->title('Statut du paiement : '.$updated->status_label)
                            ->body($updated->last_error ? Str::limit($updated->last_error, 180) : null)
                            ->color(Payment::statusColor($updated->status))
                            ->send();
                    }),
            ]);
    }
}
