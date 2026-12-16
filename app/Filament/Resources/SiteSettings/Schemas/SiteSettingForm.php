<?php

namespace App\Filament\Resources\SiteSettings\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class SiteSettingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Paramètre')
                    ->columns(2)
                    ->schema([
                        TextInput::make('label')
                            ->label('Libellé')
                            ->disabled()
                            ->dehydrated(false),
                        TextInput::make('key')
                            ->label('Clé technique')
                            ->disabled()
                            ->dehydrated(false),
                        Textarea::make('value')
                            ->label('Valeur')
                            ->helperText(fn (callable $get) => $get('hint') ?: null)
                            ->rows(fn (callable $get) => in_array($get('type'), ['textarea', 'image'], true) ? 4 : 2)
                            ->columnSpanFull(),
                    ]),

                Section::make('Métadonnées')
                    ->columns(3)
                    ->collapsed()
                    ->schema([
                        Select::make('type')
                            ->label('Type de champ')
                            ->options([
                                'text' => 'Texte',
                                'textarea' => 'Texte long',
                                'tel' => 'Téléphone',
                                'email' => 'E-mail',
                                'url' => 'URL',
                                'image' => 'Image',
                            ])
                            ->required(),
                        TextInput::make('group')
                            ->label('Groupe'),
                        Toggle::make('is_public')
                            ->label('Accessible publiquement'),
                    ]),
            ]);
    }
}
