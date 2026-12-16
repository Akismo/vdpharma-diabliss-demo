<?php

namespace App\Filament\Resources\OrderLeads\Pages;

use App\Filament\Resources\OrderLeads\OrderLeadResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditOrderLead extends EditRecord
{
    protected static string $resource = OrderLeadResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
