<?php

namespace App\Filament\Resources\Products\Schemas;

use App\Models\Product;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ProductInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Fiche produit')
                    ->columns(3)
                    ->schema([
                        ImageEntry::make('primaryImage.path')
                            ->label('Photo principale')
                            ->disk('assets')
                            ->height(110)
                            ->width(110),
                        TextEntry::make('name')
                            ->label('Nom')
                            ->weight('bold'),
                        TextEntry::make('format_label')
                            ->label('Format'),
                        TextEntry::make('net_weight_grams')
                            ->label('Poids net')
                            ->suffix(' g'),
                        TextEntry::make('price_status')
                            ->label('Statut du prix')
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
                        TextEntry::make('price_amount')
                            ->label('Prix')
                            ->formatStateUsing(fn (?int $state, Product $record) => $state !== null ? number_format($state, 0, ',', ' ').' '.$record->currency : '—'),
                        TextEntry::make('availability_status')
                            ->label('Disponibilité')
                            ->badge()
                            ->formatStateUsing(fn (string $state) => match ($state) {
                                Product::AVAILABILITY_AVAILABLE => 'Disponible',
                                Product::AVAILABILITY_OUT => 'Rupture de stock',
                                default => 'Sur demande',
                            }),
                        TextEntry::make('origin')
                            ->label('Origine')
                            ->placeholder('À confirmer'),
                        IconEntry::make('is_published')
                            ->label('Publié')
                            ->boolean(),
                        TextEntry::make('short_description')
                            ->label('Description courte')
                            ->columnSpanFull(),
                        TextEntry::make('description')
                            ->label('Description complète')
                            ->columnSpanFull(),
                    ]),

                Section::make('Vue 3D')
                    ->columns(3)
                    ->schema([
                        IconEntry::make('viewer_enabled')
                            ->label('Visionneuse activée')
                            ->boolean(),
                        TextEntry::make('model_3d_status')
                            ->label('Statut du modèle')
                            ->badge()
                            ->formatStateUsing(fn (string $state) => match ($state) {
                                Product::MODEL_VALIDATED => 'Validé',
                                Product::MODEL_PREVIEW => 'Aperçu non validé',
                                default => 'Aucun',
                            }),
                        IconEntry::make('has_validated_model')
                            ->label('Affiché sur le site')
                            ->boolean(),
                    ]),
            ]);
    }
}
