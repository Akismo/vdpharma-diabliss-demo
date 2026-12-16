<?php

namespace App\Filament\Resources\Recipes\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class RecipeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Recette')
                    ->columns(2)
                    ->schema([
                        TextInput::make('title')
                            ->label('Titre')
                            ->required()
                            ->maxLength(180)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (?string $state, callable $set) => $set('slug', str()->slug((string) $state))),
                        TextInput::make('slug')
                            ->label('Identifiant URL')
                            ->required()
                            ->maxLength(180)
                            ->unique(ignoreRecord: true),
                        TextInput::make('duration_label')
                            ->label('Temps ou repère')
                            ->placeholder('5 minutes')
                            ->maxLength(60),
                        TextInput::make('sort_order')
                            ->label('Ordre d’affichage')
                            ->numeric()
                            ->default(0),
                        Textarea::make('excerpt')
                            ->label('Accroche')
                            ->rows(2)
                            ->maxLength(300)
                            ->columnSpanFull(),
                        Textarea::make('body')
                            ->label('Préparation')
                            ->helperText('Texte simple. Séparez les paragraphes par une ligne vide. Rappelez la portion de Diabliss utilisée (4 g) et les glucides des autres ingrédients à prendre en compte.')
                            ->required()
                            ->rows(10)
                            ->columnSpanFull(),
                        FileUpload::make('image_path')
                            ->label('Visuel (facultatif)')
                            ->image()
                            ->disk('assets')
                            ->directory('images/recipes')
                            ->visibility('public')
                            ->columnSpanFull(),
                    ]),

                Section::make('Publication')
                    ->columns(3)
                    ->schema([
                        Toggle::make('is_published')
                            ->label('Publiée')
                            ->default(true),
                        DateTimePicker::make('published_at')
                            ->label('Date de publication'),
                    ]),
            ]);
    }
}
