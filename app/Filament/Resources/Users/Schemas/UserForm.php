<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Compte')
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->label('Nom')
                            ->required()
                            ->maxLength(120),
                        TextInput::make('email')
                            ->label('E-mail')
                            ->email()
                            ->required()
                            ->maxLength(180)
                            ->unique(ignoreRecord: true),
                        TextInput::make('password')
                            ->label('Mot de passe')
                            ->password()
                            ->revealable()
                            ->helperText('Laisser vide pour conserver le mot de passe actuel. 12 caractères minimum recommandés.')
                            ->minLength(8)
                            ->required(fn (string $operation) => $operation === 'create')
                            ->dehydrated(fn (?string $state) => filled($state))
                            ->columnSpanFull(),
                    ]),

                Section::make('Rôle et accès')
                    ->description('Admin : accès complet. Éditeur : catalogue et contenu. Commandes : demandes de commande et messages de contact.')
                    ->schema([
                        CheckboxList::make('roles')
                            ->label('Rôles')
                            ->relationship('roles', 'name')
                            ->columns(3)
                            ->required(),
                    ]),
            ]);
    }
}
