<?php

namespace App\Filament\Resources\OrderLeads\Pages;

use App\Filament\Resources\OrderLeads\OrderLeadResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewOrderLead extends ViewRecord
{
    protected static string $resource = OrderLeadResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
