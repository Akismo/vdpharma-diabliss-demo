<?php

namespace App\Filament\Resources\OrderLeads\Pages;

use App\Filament\Resources\OrderLeads\OrderLeadResource;
use Filament\Resources\Pages\CreateRecord;

class CreateOrderLead extends CreateRecord
{
    protected static string $resource = OrderLeadResource::class;
}
