<?php

namespace App\Filament\Resources\Roles\Schemas;

use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Spatie\Permission\Models\Permission;

class RoleForm
{
    public const PERMISSION_LABELS = [
        'products.view' => 'Voir les produits',
        'products.create' => 'Créer un produit',
        'products.update' => 'Modifier un produit',
        'products.delete' => 'Supprimer un produit',
        'orders.view' => 'Voir les demandes et messages',
        'orders.update' => 'Traiter les demandes et messages',
        'orders.export' => 'Exporter les demandes',
        'content.view' => 'Voir le contenu',
        'content.create' => 'Créer du contenu',
        'content.update' => 'Modifier du contenu',
        'content.delete' => 'Supprimer du contenu',
        'settings.manage' => 'Gérer les paramètres du site',
        'users.manage' => 'Gérer les utilisateurs et rôles',
    ];

    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Rôle')
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->label('Nom technique')
                            ->helperText('Identifiant du rôle (minuscules, sans espace), par exemple « editor ».')
                            ->required()
                            ->maxLength(60)
                            ->unique(ignoreRecord: true),
                        Hidden::make('guard_name')
                            ->default('web'),
                    ]),

                Section::make('Permissions')
                    ->schema([
                        CheckboxList::make('permissions')
                            ->label('Permissions autorisées')
                            ->relationship('permissions', 'name')
                            ->getOptionLabelFromRecordUsing(fn (Permission $record) => self::PERMISSION_LABELS[$record->name] ?? $record->name)
                            ->columns(2)
                            ->bulkToggleable()
                            ->required(),
                    ]),
            ]);
    }
}
