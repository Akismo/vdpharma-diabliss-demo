<?php

namespace App\Filament\Resources\SiteSettings\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class SiteSettingsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('group')
            ->columns([
                TextColumn::make('label')
                    ->label('Paramètre')
                    ->searchable()
                    ->weight('bold')
                    ->description(fn ($record) => $record->key),
                TextColumn::make('value')
                    ->label('Valeur')
                    ->limit(70)
                    ->placeholder('Non renseigné')
                    ->wrap(),
                TextColumn::make('group')
                    ->label('Groupe')
                    ->badge()
                    ->formatStateUsing(fn (string $state) => match ($state) {
                        'identite' => 'Identité',
                        'contact' => 'Contact',
                        'livraison' => 'Livraison',
                        'contenu' => 'Contenu',
                        'seo' => 'SEO',
                        'reseaux' => 'Réseaux sociaux',
                        'systeme' => 'Système',
                        default => $state,
                    }),
                IconColumn::make('is_public')
                    ->label('Public')
                    ->boolean()
                    ->toggleable(),
            ])
            ->filters([
                SelectFilter::make('group')
                    ->label('Groupe')
                    ->options([
                        'identite' => 'Identité',
                        'contact' => 'Contact',
                        'livraison' => 'Livraison',
                        'contenu' => 'Contenu',
                        'seo' => 'SEO',
                        'reseaux' => 'Réseaux sociaux',
                        'systeme' => 'Système',
                    ]),
            ])
            ->recordActions([
                EditAction::make(),
            ]);
    }
}
