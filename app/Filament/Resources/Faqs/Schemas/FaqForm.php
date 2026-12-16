<?php

namespace App\Filament\Resources\Faqs\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class FaqForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Question et réponse')
                    ->schema([
                        TextInput::make('question')
                            ->label('Question')
                            ->required()
                            ->maxLength(220)
                            ->columnSpanFull(),
                        Textarea::make('answer')
                            ->label('Réponse')
                            ->helperText('Réponse factuelle, sans promesse thérapeutique. Rappeler que Diabliss ne remplace pas un traitement médical si la question aborde la santé.')
                            ->required()
                            ->rows(6)
                            ->columnSpanFull(),
                    ]),

                Section::make('Classement')
                    ->columns(3)
                    ->schema([
                        Select::make('category')
                            ->label('Catégorie')
                            ->options([
                                'general' => 'Produit et composition',
                                'utilisation' => 'Utilisation et glucides',
                                'commande' => 'Commande et livraison',
                                'produit' => 'Informations complémentaires',
                            ])
                            ->required()
                            ->default('general'),
                        TextInput::make('sort_order')
                            ->label('Ordre d’affichage')
                            ->numeric()
                            ->default(0),
                        Toggle::make('is_published')
                            ->label('Publiée')
                            ->default(true),
                    ]),
            ]);
    }
}
