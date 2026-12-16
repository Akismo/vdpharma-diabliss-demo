<?php

namespace App\Filament\Resources\OrderLeads;

use App\Filament\Concerns\ChecksPermissions;
use App\Filament\Resources\OrderLeads\Pages\CreateOrderLead;
use App\Filament\Resources\OrderLeads\Pages\EditOrderLead;
use App\Filament\Resources\OrderLeads\Pages\ListOrderLeads;
use App\Filament\Resources\OrderLeads\Pages\ViewOrderLead;
use App\Filament\Resources\OrderLeads\Schemas\OrderLeadForm;
use App\Filament\Resources\OrderLeads\Schemas\OrderLeadInfolist;
use App\Filament\Resources\OrderLeads\Tables\OrderLeadsTable;
use App\Models\OrderLead;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class OrderLeadResource extends Resource
{
    use ChecksPermissions;

    protected static ?string $model = OrderLead::class;

    public static function permissionPrefix(): string
    {
        return 'orders';
    }

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedShoppingBag;

    protected static string|UnitEnum|null $navigationGroup = 'Commandes';

    protected static ?string $navigationLabel = 'Demandes de commande';

    protected static ?string $modelLabel = 'demande de commande';

    protected static ?string $pluralModelLabel = 'demandes de commande';

    protected static ?string $recordTitleAttribute = 'reference';

    protected static ?int $navigationSort = 1;

    public static function getNavigationBadge(): ?string
    {
        $count = static::getModel()::query()->where('status', OrderLead::STATUS_NEW)->count();

        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): string|array|null
    {
        return 'warning';
    }

    public static function form(Schema $schema): Schema
    {
        return OrderLeadForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return OrderLeadInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return OrderLeadsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListOrderLeads::route('/'),
            'create' => CreateOrderLead::route('/create'),
            'view' => ViewOrderLead::route('/{record}'),
            'edit' => EditOrderLead::route('/{record}/edit'),
        ];
    }
}
