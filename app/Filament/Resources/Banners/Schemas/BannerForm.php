<?php

namespace App\Filament\Resources\Banners\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class BannerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Bandeau')
                    ->columns(2)
                    ->schema([
                        TextInput::make('key')
                            ->label('Clé technique')
                            ->helperText('Identifiant unique, par exemple « home-top » ou « promo-500g ».')
                            ->required()
                            ->maxLength(80)
                            ->unique(ignoreRecord: true),
                        TextInput::make('title')
                            ->label('Titre')
                            ->required()
                            ->maxLength(180),
                        TextInput::make('subtitle')
                            ->label('Sous-titre')
                            ->maxLength(220)
                            ->columnSpanFull(),
                        Textarea::make('body')
                            ->label('Texte')
                            ->rows(3)
                            ->columnSpanFull(),
                        FileUpload::make('image_path')
                            ->label('Visuel (facultatif)')
                            ->image()
                            ->disk('assets')
                            ->directory('images/banners')
                            ->visibility('public')
                            ->columnSpanFull(),
                        TextInput::make('cta_label')
                            ->label('Libellé du bouton')
                            ->maxLength(60),
                        TextInput::make('cta_url')
                            ->label('Lien du bouton')
                            ->helperText('URL relative (/produits) ou absolue (https://wa.me/...).')
                            ->maxLength(255),
                    ]),

                Section::make('Diffusion')
                    ->columns(2)
                    ->schema([
                        Toggle::make('is_active')
                            ->label('Actif')
                            ->default(false),
                        TextInput::make('sort_order')
                            ->label('Ordre d’affichage')
                            ->numeric()
                            ->default(0),
                        DateTimePicker::make('starts_at')
                            ->label('Début de diffusion'),
                        DateTimePicker::make('ends_at')
                            ->label('Fin de diffusion')
                            ->after('starts_at'),
                    ]),
            ]);
    }
}
