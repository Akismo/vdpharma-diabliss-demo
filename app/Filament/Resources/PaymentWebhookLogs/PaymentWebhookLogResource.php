<?php

namespace App\Filament\Resources\PaymentWebhookLogs;

use App\Filament\Concerns\ChecksPermissions;
use App\Filament\Resources\PaymentWebhookLogs\Pages\ListPaymentWebhookLogs;
use App\Models\PaymentWebhookLog;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

class PaymentWebhookLogResource extends Resource
{
    use ChecksPermissions;

    protected static ?string $model = PaymentWebhookLog::class;

    public static function permissionPrefix(): string
    {
        return 'logs';
    }

    protected static function permissionName(string $ability): string
    {
        return 'logs.view';
    }

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedShieldCheck;

    protected static string|UnitEnum|null $navigationGroup = 'Réglages';

    protected static ?string $navigationLabel = 'Webhooks SasPay';

    protected static ?string $modelLabel = 'webhook SasPay';

    protected static ?string $pluralModelLabel = 'webhooks SasPay';

    protected static ?string $recordTitleAttribute = 'event';

    protected static ?int $navigationSort = 5;

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit(Model $record): bool
    {
        return false;
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function canDeleteAny(): bool
    {
        return false;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('received_at', 'desc')
            ->columns([
                TextColumn::make('received_at')
                    ->label('Reçu le')
                    ->dateTime('d/m/Y H:i:s')
                    ->sortable(),
                TextColumn::make('event')
                    ->label('Événement')
                    ->badge()
                    ->placeholder('—'),
                TextColumn::make('transaction_id')
                    ->label('Transaction')
                    ->placeholder('—')
                    ->copyable()
                    ->searchable(),
                TextColumn::make('reference')
                    ->label('Référence')
                    ->placeholder('—')
                    ->toggleable(),
                IconColumn::make('signature_valid')
                    ->label('Signature valide')
                    ->boolean(),
                TextColumn::make('outcome')
                    ->label('Résultat')
                    ->badge()
                    ->formatStateUsing(fn (string $state, PaymentWebhookLog $record) => $record->outcome_label)
                    ->color(fn (string $state) => match ($state) {
                        PaymentWebhookLog::OUTCOME_PROCESSED => 'success',
                        PaymentWebhookLog::OUTCOME_TEST_RECEIVED => 'info',
                        PaymentWebhookLog::OUTCOME_UNMATCHED, PaymentWebhookLog::OUTCOME_ALREADY_PAID => 'warning',
                        PaymentWebhookLog::OUTCOME_INVALID_SIGNATURE,
                        PaymentWebhookLog::OUTCOME_STALE_TIMESTAMP,
                        PaymentWebhookLog::OUTCOME_SECRET_MISSING,
                        PaymentWebhookLog::OUTCOME_AMOUNT_MISMATCH,
                        PaymentWebhookLog::OUTCOME_ERROR => 'danger',
                        default => 'gray',
                    }),
                TextColumn::make('message')
                    ->label('Détail')
                    ->wrap()
                    ->limit(120)
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('event')
                    ->label('Événement')
                    ->options([
                        'transaction.success' => 'transaction.success',
                        'transaction.failed' => 'transaction.failed',
                        'transaction.cancelled' => 'transaction.cancelled',
                        'transaction.created' => 'transaction.created',
                        'webhook.test' => 'webhook.test',
                    ]),
                SelectFilter::make('outcome')
                    ->label('Résultat')
                    ->options([
                        PaymentWebhookLog::OUTCOME_PROCESSED => 'Traité',
                        PaymentWebhookLog::OUTCOME_TEST_RECEIVED => 'Test reçu',
                        PaymentWebhookLog::OUTCOME_IGNORED_EVENT => 'Événement ignoré',
                        PaymentWebhookLog::OUTCOME_UNMATCHED => 'Transaction non rapprochée',
                        PaymentWebhookLog::OUTCOME_ALREADY_PAID => 'Déjà payé',
                        PaymentWebhookLog::OUTCOME_AMOUNT_MISMATCH => 'Montant incohérent',
                        PaymentWebhookLog::OUTCOME_INVALID_SIGNATURE => 'Signature invalide',
                        PaymentWebhookLog::OUTCOME_STALE_TIMESTAMP => 'Horodatage hors tolérance',
                        PaymentWebhookLog::OUTCOME_SECRET_MISSING => 'Secret non configuré',
                        PaymentWebhookLog::OUTCOME_INVALID_PAYLOAD => 'Charge utile invalide',
                        PaymentWebhookLog::OUTCOME_ERROR => 'Erreur de traitement',
                    ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPaymentWebhookLogs::route('/'),
        ];
    }
}
