<?php

namespace App\Filament\Resources\ContactMessages\Schemas;

use App\Models\ContactMessage;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ContactMessageInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Message')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('subject')
                            ->label('Objet')
                            ->weight('bold')
                            ->columnSpanFull(),
                        TextEntry::make('status')
                            ->label('Statut')
                            ->badge()
                            ->formatStateUsing(fn (string $state) => ContactMessage::statusOptions()[$state] ?? $state)
                            ->color(fn (string $state) => match ($state) {
                                ContactMessage::STATUS_NEW => 'warning',
                                ContactMessage::STATUS_READ => 'info',
                                default => 'gray',
                            }),
                        TextEntry::make('created_at')
                            ->label('Reçu le')
                            ->dateTime('d/m/Y à H:i'),
                        TextEntry::make('name')
                            ->label('Nom'),
                        TextEntry::make('phone')
                            ->label('Téléphone')
                            ->placeholder('Non renseigné'),
                        TextEntry::make('email')
                            ->label('E-mail')
                            ->placeholder('Non renseigné')
                            ->columnSpanFull(),
                        TextEntry::make('message')
                            ->label('Contenu')
                            ->columnSpanFull(),
                    ]),

                Section::make('Suivi interne')
                    ->schema([
                        TextEntry::make('internal_notes')
                            ->label('Notes internes')
                            ->placeholder('Aucune note'),
                    ]),
            ]);
    }
}
