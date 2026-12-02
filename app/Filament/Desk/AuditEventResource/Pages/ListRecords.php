<?php

namespace App\Filament\Desk\AuditEventResource\Pages;

use App\Filament\Desk\AuditEventResource;
use Filament\Resources\Pages\ListRecords as BasePage;

class ListRecords extends BasePage
{
    protected static string $resource = AuditEventResource::class;
}
