<?php

namespace App\Filament\Resources\OrderLeads\Schemas;

use App\Models\OrderLead;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class OrderLeadForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Client')
                    ->columns(2)
                    ->schema([
                        TextInput::make('customer_name')
                            ->label('Nom du client')
                            ->required()
                            ->maxLength(120),
                        TextInput::make('phone')
                            ->label('Téléphone / WhatsApp')
                            ->tel()
                            ->required()
                            ->maxLength(32),
                        TextInput::make('email')
                            ->label('E-mail')
                            ->email()
                            ->maxLength(190)
                            ->helperText('Requis pour un paiement en ligne SasPay.'),
                        TextInput::make('commune')
                            ->label('Commune')
                            ->maxLength(120),
                        TextInput::make('quantity')
                            ->label('Quantité')
                            ->numeric()
                            ->minValue(1)
                            ->maxValue(200)
                            ->default(1)
                            ->required(),
                        Select::make('product_id')
                            ->label('Produit')
                            ->relationship('product', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),
                        Select::make('source')
                            ->label('Origine de la demande')
                            ->options([
                                'form' => 'Formulaire du site',
                                'whatsapp' => 'WhatsApp',
                                'phone' => 'Téléphone',
                                'catalogue' => 'Catalogue',
                                'product_page' => 'Fiche produit',
                                'online_payment' => 'Paiement en ligne',
                            ])
                            ->default('form')
                            ->required(),
                        Textarea::make('message')
                            ->label('Précisions du client')
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),

                Section::make('Suivi interne')
                    ->columns(2)
                    ->schema([
                        Select::make('status')
                            ->label('Statut')
                            ->options(OrderLead::statusOptions())
                            ->default(OrderLead::STATUS_NEW)
                            ->required(),
                        DateTimePicker::make('contacted_at')
                            ->label('Premier contact'),
                        Textarea::make('internal_notes')
                            ->label('Notes internes')
                            ->helperText('Visible uniquement dans l’administration.')
                            ->rows(4)
                            ->columnSpanFull(),
                        Toggle::make('marketing_consent')
                            ->label('Le client accepte d’être recontacté'),
                    ]),
            ]);
    }
}
