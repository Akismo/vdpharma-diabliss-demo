<?php

namespace App\Filament\Resources\ActivityLogs;

use App\Filament\Concerns\ChecksPermissions;
use App\Filament\Resources\ActivityLogs\Pages\ListActivityLogs;
use App\Models\ActivityLog;
use App\Models\Banner;
use App\Models\Faq;
use App\Models\Ingredient;
use App\Models\Page;
use App\Models\Product;
use App\Models\Recipe;
use App\Models\SiteSetting;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use UnitEnum;

class ActivityLogResource extends Resource
{
    use ChecksPermissions;

    protected static ?string $model = ActivityLog::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClock;

    protected static string|UnitEnum|null $navigationGroup = 'Réglages';

    protected static ?string $navigationLabel = 'Journal des modifications';

    protected static ?string $modelLabel = 'entrée du journal';

    protected static ?string $pluralModelLabel = 'journal des modifications';

    protected static ?int $navigationSort = 4;

    public static function permissionPrefix(): string
    {
        return 'logs';
    }

    protected static function permissionName(string $ability): string
    {
        return 'logs.view';
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit($record): bool
    {
        return false;
    }

    public static function canDelete($record): bool
    {
        return false;
    }

    public static function canDeleteAny(): bool
    {
        return false;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('created_at')
                    ->label('Date')
                    ->dateTime('d/m/Y H:i:s')
                    ->sortable(),
                TextColumn::make('user.name')
                    ->label('Utilisateur')
                    ->placeholder('Système'),
                TextColumn::make('subject_type_label')
                    ->label('Type')
                    ->badge(),
                TextColumn::make('subject_label')
                    ->label('Élément')
                    ->searchable()
                    ->wrap()
                    ->limit(60),
                TextColumn::make('event')
                    ->label('Action')
                    ->badge()
                    ->formatStateUsing(fn (string $state, ActivityLog $record) => $record->event_label)
                    ->color(fn (string $state) => match ($state) {
                        ActivityLog::EVENT_CREATED => 'success',
                        ActivityLog::EVENT_UPDATED => 'info',
                        ActivityLog::EVENT_DELETED => 'danger',
                        default => 'gray',
                    }),
                TextColumn::make('changes_summary')
                    ->label('Détail des changements')
                    ->state(fn (ActivityLog $record) => $record->changes_summary)
                    ->wrap()
                    ->limit(160)
                    ->toggleable(),
            ])
            ->filters([
                SelectFilter::make('event')
                    ->label('Action')
                    ->options([
                        ActivityLog::EVENT_CREATED => 'Création',
                        ActivityLog::EVENT_UPDATED => 'Modification',
                        ActivityLog::EVENT_DELETED => 'Suppression',
                    ]),
                SelectFilter::make('subject_type')
                    ->label('Type d’élément')
                    ->options([
                        Product::class => 'Produit',
                        Ingredient::class => 'Ingrédient',
                        Faq::class => 'Question FAQ',
                        Recipe::class => 'Recette',
                        Page::class => 'Page',
                        Banner::class => 'Bandeau',
                        SiteSetting::class => 'Paramètre du site',
                    ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListActivityLogs::route('/'),
        ];
    }
}
