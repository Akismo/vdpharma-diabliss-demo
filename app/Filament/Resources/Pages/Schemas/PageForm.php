<?php

namespace App\Filament\Resources\Pages\Schemas;

use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Contenu de la page')
                    ->columns(2)
                    ->schema([
                        TextInput::make('title')
                            ->label('Titre')
                            ->required()
                            ->maxLength(180),
                        TextInput::make('slug')
                            ->label('Identifiant URL')
                            ->helperText('Pages fixes : a-propos, mentions-legales, politique-confidentialite, conditions-generales-vente. Modifier ce champ sur une page fixe casserait son adresse : ne le changer que pour une nouvelle page.')
                            ->required()
                            ->maxLength(180)
                            ->unique(ignoreRecord: true),
                        TextInput::make('subtitle')
                            ->label('Sous-titre')
                            ->maxLength(220)
                            ->columnSpanFull(),
                        RichEditor::make('body')
                            ->label('Contenu')
                            ->helperText('Ne pas publier d’allégation thérapeutique, de mention « zéro sucre » ou de chiffre non vérifié.')
                            ->columnSpanFull(),
                        Select::make('template')
                            ->label('Gabarit')
                            ->options([
                                'page' => 'Page standard',
                                'legal' => 'Page légale',
                                'about' => 'À propos',
                            ])
                            ->default('page')
                            ->required(),
                        TextInput::make('sort_order')
                            ->label('Ordre d’affichage')
                            ->numeric()
                            ->default(0),
                    ]),

                Section::make('Référencement')
                    ->columns(2)
                    ->schema([
                        TextInput::make('meta_title')
                            ->label('Titre SEO')
                            ->maxLength(180)
                            ->columnSpanFull(),
                        Textarea::make('meta_description')
                            ->label('Description SEO')
                            ->rows(2)
                            ->maxLength(300)
                            ->columnSpanFull(),
                    ]),

                Section::make('Publication')
                    ->schema([
                        Toggle::make('is_published')
                            ->label('Publiée')
                            ->helperText('Les conditions générales de vente ne doivent être publiées qu’après validation par la société.'),
                    ]),
            ]);
    }
}
