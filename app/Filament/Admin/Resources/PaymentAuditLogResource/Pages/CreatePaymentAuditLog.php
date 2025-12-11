<?php

namespace App\Filament\Admin\Resources\PaymentAuditLogResource\Pages;

use App\Filament\Admin\Resources\PaymentAuditLogResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreatePaymentAuditLog extends CreateRecord
{
    protected static string $resource = PaymentAuditLogResource::class;
}
