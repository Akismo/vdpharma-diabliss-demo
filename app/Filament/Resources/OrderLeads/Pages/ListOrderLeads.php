<?php

namespace App\Filament\Resources\OrderLeads\Pages;

use App\Filament\Resources\OrderLeads\OrderLeadResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListOrderLeads extends ListRecords
{
    protected static string $resource = OrderLeadResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
