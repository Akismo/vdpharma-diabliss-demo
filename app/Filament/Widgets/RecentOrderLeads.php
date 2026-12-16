<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\OrderLeads\OrderLeadResource;
use App\Models\OrderLead;
use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class RecentOrderLeads extends TableWidget
{
    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    public static function canView(): bool
    {
        return auth()->user()?->can('orders.view') ?? false;
    }

    public function table(Table $table): Table
    {
        return $table
            ->heading('Dernières demandes de commande')
            ->query(OrderLead::query()->with('product')->latest()->limit(8))
            ->columns([
                TextColumn::make('reference')
                    ->label('Référence')
                    ->copyable(),
                TextColumn::make('customer_name')
                    ->label('Client')
                    ->description(fn (OrderLead $record) => $record->phone),
                TextColumn::make('product.name')
                    ->label('Produit')
                    ->placeholder('—'),
                TextColumn::make('quantity')
                    ->label('Qté'),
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
                TextColumn::make('created_at')
                    ->label('Reçue le')
                    ->dateTime('d/m/Y H:i'),
            ])
            ->emptyStateHeading('Aucune demande de commande pour le moment')
            ->emptyStateDescription('Les demandes envoyées depuis les fiches produit apparaîtront ici.')
            ->recordActions([
                Action::make('view')
                    ->label('Ouvrir')
                    ->url(fn (OrderLead $record) => OrderLeadResource::getUrl('view', ['record' => $record])),
            ])
            ->paginated(false);
    }
}
