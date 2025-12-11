<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\PaymentAuditLogResource\Pages;
use App\Models\PaymentAuditLog;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Table;
use Filament\Tables;

class PaymentAuditLogResource extends Resource
{
    protected static ?string $model = PaymentAuditLog::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';
    protected static ?string $navigationGroup = 'System';
    protected static ?int $navigationSort = 99;
    protected static ?string $navigationLabel = 'Payment Logs'; // Add this line

    public static function form(Form $form): Form
    {
        return $form->schema([]); // read-only, so no form needed
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('payment_id')->label('Payment ID'),
                Tables\Columns\TextColumn::make('user.name')->label('User')->searchable(),
                Tables\Columns\TextColumn::make('amount')->money('PHP'),
                Tables\Columns\TextColumn::make('payment_method'),
                Tables\Columns\TextColumn::make('status')->badge(),
                Tables\Columns\TextColumn::make('logged_at')->label('Paid at')->dateTime(),
            ])
            ->defaultSort('logged_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPaymentAuditLogs::route('/'),
        ];
    }
}
