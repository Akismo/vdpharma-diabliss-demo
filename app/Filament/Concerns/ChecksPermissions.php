<?php

namespace App\Filament\Concerns;

use Illuminate\Database\Eloquent\Model;

/**
 * Autorisation des ressources Filament basée sur les permissions Spatie.
 *
 * Chaque ressource déclare un préfixe de permission :
 *   products.view / products.create / products.update / products.delete
 *   content.*  (pages, FAQ, recettes, ingrédients, bandeaux)
 *   orders.view / orders.update / orders.export
 *   payments.view / payments.update (paiements en ligne SasPay)
 *   settings.manage
 *   users.manage
 */
trait ChecksPermissions
{
    abstract public static function permissionPrefix(): string;

    protected static function permissionName(string $ability): string
    {
        return static::permissionPrefix().'.'.$ability;
    }

    protected static function userCan(string $ability): bool
    {
        $user = auth()->user();

        return $user !== null && $user->can(static::permissionName($ability));
    }

    public static function canAccess(): bool
    {
        return static::canViewAny();
    }

    public static function canViewAny(): bool
    {
        return static::userCan('view');
    }

    public static function canView(Model $record): bool
    {
        return static::userCan('view');
    }

    public static function canCreate(): bool
    {
        return static::userCan('create');
    }

    public static function canEdit(Model $record): bool
    {
        return static::userCan('update');
    }

    public static function canDelete(Model $record): bool
    {
        return static::userCan('delete');
    }

    public static function canDeleteAny(): bool
    {
        return static::userCan('delete');
    }

    public static function canReorder(): bool
    {
        return static::userCan('update');
    }
}
