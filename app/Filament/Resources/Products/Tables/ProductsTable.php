<?php

namespace App\Filament\Resources\Products\Tables;

use App\Models\Product;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class ProductsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->columns([
                ImageColumn::make('primaryImage.path')
                    ->label('Visuel')
                    ->disk('assets')
                    ->height(48)
                    ->width(48)
                    ->square(),
                TextColumn::make('name')
                    ->label('Produit')
                    ->searchable()
                    ->sortable()
                    ->description(fn (Product $record) => $record->format_label.' · '.$record->net_weight_label),
                TextColumn::make('price_amount')
                    ->label('Prix')
                    ->formatStateUsing(fn (?int $state) => $state ? number_format($state, 0, ',', ' ').' XOF' : '—')
                    ->sortable(),
                TextColumn::make('price_status')
                    ->label('Statut prix')
                    ->badge()
                    ->formatStateUsing(fn (string $state) => match ($state) {
                        Product::PRICE_CONFIRMED => 'Confirmé',
                        Product::PRICE_HIDDEN => 'Masqué',
                        default => 'À confirmer',
                    })
                    ->color(fn (string $state) => match ($state) {
                        Product::PRICE_CONFIRMED => 'success',
                        Product::PRICE_HIDDEN => 'gray',
                        default => 'warning',
                    }),
                TextColumn::make('availability_status')
                    ->label('Disponibilité')
                    ->badge()
                    ->formatStateUsing(fn (string $state) => match ($state) {
                        Product::AVAILABILITY_AVAILABLE => 'Disponible',
                        Product::AVAILABILITY_OUT => 'Rupture',
                        default => 'Sur demande',
                    })
                    ->color(fn (string $state) => match ($state) {
                        Product::AVAILABILITY_AVAILABLE => 'success',
                        Product::AVAILABILITY_OUT => 'danger',
                        default => 'info',
                    }),
                IconColumn::make('is_published')
                    ->label('Publié')
                    ->boolean(),
                IconColumn::make('has_validated_model')
                    ->label('3D')
                    ->boolean(),
                TextColumn::make('updated_at')
                    ->label('Modifié le')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('price_status')
                    ->label('Statut du prix')
                    ->options([
                        Product::PRICE_PENDING => 'À confirmer',
                        Product::PRICE_CONFIRMED => 'Confirmé',
                        Product::PRICE_HIDDEN => 'Masqué',
                    ]),
                SelectFilter::make('availability_status')
                    ->label('Disponibilité')
                    ->options([
                        Product::AVAILABILITY_AVAILABLE => 'Disponible',
                        Product::AVAILABILITY_ON_REQUEST => 'Sur demande',
                        Product::AVAILABILITY_OUT => 'Rupture de stock',
                    ]),
                TernaryFilter::make('is_published')
                    ->label('Publication'),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
