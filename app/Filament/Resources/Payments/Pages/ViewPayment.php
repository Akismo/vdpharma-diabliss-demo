<?php

namespace App\Filament\Resources\Payments\Pages;

use App\Filament\Resources\Payments\PaymentResource;
use App\Models\Payment;
use App\Services\Payments\PaymentManager;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;
use Illuminate\Support\Str;

class ViewPayment extends ViewRecord
{
    protected static string $resource = PaymentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('verifyNow')
                ->label('Vérifier auprès de SasPay')
                ->icon('heroicon-o-arrow-path')
                ->color('info')
                ->visible(fn () => auth()->user()?->can('payments.update') ?? false)
                ->requiresConfirmation()
                ->modalHeading('Vérifier le paiement')
                ->modalDescription('Le statut réel sera redemandé à SasPay (session de checkout puis transaction). Aucun statut n’est modifié sans confirmation de SasPay.')
                ->action(function () {
                    /** @var Payment $record */
                    $record = $this->getRecord();
                    $updated = app(PaymentManager::class)->refresh($record);

                    Notification::make()
                        ->title('Statut du paiement : '.$updated->status_label)
                        ->body($updated->last_error ? Str::limit($updated->last_error, 180) : null)
                        ->color(Payment::statusColor($updated->status))
                        ->send();

                    $this->redirect(static::getResource()::getUrl('view', ['record' => $record]));
                }),
        ];
    }
}
