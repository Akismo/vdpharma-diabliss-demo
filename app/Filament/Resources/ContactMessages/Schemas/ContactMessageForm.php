<?php

namespace App\Filament\Resources\ContactMessages\Schemas;

use App\Models\ContactMessage;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ContactMessageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Traitement du message')
                    ->columns(2)
                    ->schema([
                        Select::make('status')
                            ->label('Statut')
                            ->options(ContactMessage::statusOptions())
                            ->required(),
                        Textarea::make('internal_notes')
                            ->label('Notes internes')
                            ->helperText('Visible uniquement dans l’administration.')
                            ->rows(4)
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
