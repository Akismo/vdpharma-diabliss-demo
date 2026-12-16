<?php

namespace App\Filament\Resources\Products\Schemas;

use App\Models\Product;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Identité du produit')
                    ->description('Nom, description et argumentaire affichés sur la fiche produit.')
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->label('Nom')
                            ->required()
                            ->maxLength(150)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (?string $state, callable $set) => $set('slug', str()->slug((string) $state))),
                        TextInput::make('slug')
                            ->label('Identifiant URL')
                            ->required()
                            ->maxLength(150)
                            ->unique(ignoreRecord: true)
                            ->prefix('vdpharma.com/produits/'),
                        TextInput::make('subtitle')
                            ->label('Sous-titre')
                            ->maxLength(180)
                            ->columnSpanFull(),
                        Textarea::make('short_description')
                            ->label('Description courte')
                            ->required()
                            ->rows(3)
                            ->maxLength(600)
                            ->columnSpanFull(),
                        Textarea::make('description')
                            ->label('Description complète')
                            ->required()
                            ->rows(7)
                            ->columnSpanFull(),
                        Textarea::make('usage_notes')
                            ->label('Mode d’emploi')
                            ->rows(3)
                            ->columnSpanFull(),
                        Textarea::make('composition_summary')
                            ->label('Résumé de la composition')
                            ->helperText('Reprendre la liste d’ingrédients de l’emballage, sans ajout.')
                            ->rows(2)
                            ->columnSpanFull(),
                    ]),

                Section::make('Format et conditionnement')
                    ->columns(2)
                    ->schema([
                        TextInput::make('net_weight_grams')
                            ->label('Poids net (g)')
                            ->numeric()
                            ->required()
                            ->minValue(1),
                        Select::make('packaging_type')
                            ->label('Type de conditionnement')
                            ->options([
                                'pouch' => 'Sachet refermable',
                                'box' => 'Boîte',
                                'bag' => 'Sachet',
                            ])
                            ->required()
                            ->default('pouch'),
                        TextInput::make('packaging_label')
                            ->label('Libellé du format')
                            ->placeholder('Sachet refermable'),
                        TextInput::make('origin')
                            ->label('Origine')
                            ->placeholder('Inde'),
                        TextInput::make('units_per_pack')
                            ->label('Nombre d’unités par pack')
                            ->numeric()
                            ->minValue(1),
                        TextInput::make('unit_weight_grams')
                            ->label('Poids d’une unité (g)')
                            ->numeric()
                            ->minValue(1),
                    ]),

                Section::make('Prix et disponibilité')
                    ->description('Le prix n’est affiché publiquement que si le statut est « confirmé » et qu’un montant est renseigné.')
                    ->columns(3)
                    ->schema([
                        TextInput::make('price_amount')
                            ->label('Prix')
                            ->numeric()
                            ->minValue(0)
                            ->helperText('Montant entier en francs CFA.'),
                        TextInput::make('currency')
                            ->label('Devise')
                            ->default('XOF')
                            ->required()
                            ->maxLength(3),
                        Select::make('price_status')
                            ->label('Statut du prix')
                            ->options([
                                Product::PRICE_PENDING => 'À confirmer',
                                Product::PRICE_CONFIRMED => 'Confirmé',
                                Product::PRICE_HIDDEN => 'Masqué',
                            ])
                            ->required()
                            ->default(Product::PRICE_PENDING),
                        Select::make('availability_status')
                            ->label('Disponibilité')
                            ->options([
                                Product::AVAILABILITY_AVAILABLE => 'Disponible',
                                Product::AVAILABILITY_ON_REQUEST => 'Sur demande',
                                Product::AVAILABILITY_OUT => 'Rupture de stock',
                            ])
                            ->required()
                            ->default(Product::AVAILABILITY_ON_REQUEST),
                    ]),

                Section::make('Photos du produit')
                    ->description('Utiliser uniquement des photos réelles et vérifiées. Les visuels générés ne doivent pas être publiés comme photos produit.')
                    ->schema([
                        Repeater::make('images')
                            ->relationship()
                            ->label('Photos')
                            ->orderColumn('sort_order')
                            ->columns(2)
                            ->schema([
                                FileUpload::make('path')
                                    ->label('Fichier image')
                                    ->image()
                                    ->disk('assets')
                                    ->directory('images/products')
                                    ->visibility('public')
                                    ->required(),
                                TextInput::make('alt_text')
                                    ->label('Texte alternatif')
                                    ->required()
                                    ->maxLength(180),
                                Select::make('view_type')
                                    ->label('Face')
                                    ->options([
                                        'front' => 'Avant',
                                        'back' => 'Arrière',
                                        'side' => 'Côté',
                                        'lifestyle' => 'Mise en situation',
                                    ])
                                    ->default('front')
                                    ->required(),
                                Toggle::make('is_primary')
                                    ->label('Photo principale'),
                            ])
                            ->defaultItems(0)
                            ->addActionLabel('Ajouter une photo')
                            ->collapsible(),
                    ]),

                Section::make('Ingrédients')
                    ->schema([
                        CheckboxList::make('ingredients')
                            ->relationship('ingredients', 'name')
                            ->label('Ingrédients présents dans ce produit')
                            ->columns(3)
                            ->searchable()
                            ->bulkToggleable(),
                    ]),

                Section::make('Nutrition')
                    ->columns(2)
                    ->schema([
                        Textarea::make('nutrition_source_note')
                            ->label('Source et remarques nutritionnelles')
                            ->rows(2)
                            ->columnSpanFull(),
                        Repeater::make('nutritionFacts')
                            ->relationship()
                            ->label('Tableau nutritionnel')
                            ->orderColumn('sort_order')
                            ->columns(3)
                            ->schema([
                                TextInput::make('label')->label('Repère')->required(),
                                TextInput::make('value_per_100')->label('Pour 100 g'),
                                TextInput::make('value_per_portion')->label('Par portion'),
                            ])
                            ->defaultItems(0)
                            ->addActionLabel('Ajouter une ligne')
                            ->collapsible()
                            ->columnSpanFull(),
                    ]),

                Section::make('Publication et référencement')
                    ->columns(2)
                    ->schema([
                        Toggle::make('is_published')
                            ->label('Publié')
                            ->default(false),
                        Toggle::make('is_featured')
                            ->label('Mis en avant'),
                        TextInput::make('sort_order')
                            ->label('Ordre d’affichage')
                            ->numeric()
                            ->default(0),
                        DateTimePicker::make('published_at')
                            ->label('Date de publication'),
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

                Section::make('Vue 3D')
                    ->description('La visionneuse ne s’affiche sur le site que si un modèle est présent ET que le statut est « validé ».')
                    ->columns(2)
                    ->collapsed()
                    ->schema([
                        Toggle::make('viewer_enabled')
                            ->label('Activer la visionneuse'),
                        Select::make('model_3d_status')
                            ->label('Statut de validation du modèle')
                            ->options([
                                Product::MODEL_NONE => 'Aucun modèle',
                                Product::MODEL_PREVIEW => 'Aperçu non validé',
                                Product::MODEL_VALIDATED => 'Validé',
                            ])
                            ->required()
                            ->default(Product::MODEL_NONE),
                        FileUpload::make('model_3d_path')
                            ->label('Modèle 3D (.glb)')
                            ->disk('assets')
                            ->directory('models')
                            ->visibility('public')
                            ->acceptedFileTypes(['model/gltf-binary', 'application/octet-stream'])
                            ->maxSize(20480)
                            ->columnSpanFull(),
                        FileUpload::make('model_poster_path')
                            ->label('Image de secours')
                            ->image()
                            ->disk('assets')
                            ->directory('images/products')
                            ->visibility('public')
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
