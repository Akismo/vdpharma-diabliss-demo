<?php

namespace App\Filament\Resources\Pages\Tables;

use App\Models\Page;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PagesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->columns([
                TextColumn::make('title')
                    ->label('Page')
                    ->searchable()
                    ->weight('bold')
                    ->description(fn (Page $record) => $record->slug),
                TextColumn::make('template')
                    ->label('Gabarit')
                    ->badge()
                    ->formatStateUsing(fn (string $state) => match ($state) {
                        'legal' => 'Légale',
                        'about' => 'À propos',
                        default => 'Standard',
                    }),
                IconColumn::make('is_published')
                    ->label('Publiée')
                    ->boolean(),
                TextColumn::make('updated_at')
                    ->label('Modifiée le')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])
            ->recordActions([
                EditAction::make(),
            ]);
    }
}
