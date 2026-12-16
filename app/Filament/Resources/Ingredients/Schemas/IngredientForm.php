<?php

namespace App\Filament\Resources\Ingredients\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class IngredientForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Ingrédient')
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->label('Nom')
                            ->required()
                            ->maxLength(120)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (?string $state, callable $set) => $set('slug', str()->slug((string) $state))),
                        TextInput::make('slug')
                            ->label('Identifiant URL')
                            ->required()
                            ->maxLength(120)
                            ->unique(ignoreRecord: true),
                        Textarea::make('description')
                            ->label('Description')
                            ->helperText('Présentation générale de la plante ou de l’ingrédient, sans allégation de santé.')
                            ->required()
                            ->rows(4)
                            ->columnSpanFull(),
                        FileUpload::make('image_path')
                            ->label('Visuel')
                            ->helperText('Utiliser uniquement un recadrage de la photo réelle fournie. Ne pas générer de visuel.')
                            ->image()
                            ->disk('assets')
                            ->directory('images/ingredients')
                            ->visibility('public')
                            ->columnSpanFull(),
                        Textarea::make('source_note')
                            ->label('Note de source')
                            ->rows(2)
                            ->columnSpanFull(),
                    ]),

                Section::make('Publication')
                    ->columns(2)
                    ->schema([
                        Toggle::make('is_confirmed')
                            ->label('Présence confirmée sur l’étiquette')
                            ->helperText('À laisser activé uniquement pour un ingrédient figurant réellement sur l’emballage.')
                            ->default(true),
                        TextInput::make('sort_order')
                            ->label('Ordre d’affichage')
                            ->numeric()
                            ->default(0),
                    ]),
            ]);
    }
}
