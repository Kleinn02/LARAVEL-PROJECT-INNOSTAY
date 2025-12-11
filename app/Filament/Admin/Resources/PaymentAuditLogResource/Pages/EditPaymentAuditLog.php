<?php

namespace App\Filament\Admin\Resources\PaymentAuditLogResource\Pages;

use App\Filament\Admin\Resources\PaymentAuditLogResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPaymentAuditLog extends EditRecord
{
    protected static string $resource = PaymentAuditLogResource::class;

    protected function getHeaderActions(): array
    {
        return [
            //Actions\DeleteAction::make(),
        ];
    }
}
