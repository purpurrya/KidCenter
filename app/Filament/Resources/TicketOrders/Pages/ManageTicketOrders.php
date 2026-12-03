<?php

declare(strict_types=1);

namespace App\Filament\Resources\TicketOrders\Pages;

use App\Filament\Resources\TicketOrders\TicketOrderResource;
use Filament\Resources\Pages\ManageRecords;

class ManageTicketOrders extends ManageRecords
{
    protected static string $resource = TicketOrderResource::class;
}
