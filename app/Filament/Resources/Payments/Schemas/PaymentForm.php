<?php

namespace App\Filament\Resources\Payments\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class PaymentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_id')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->required(),
                Select::make('type')
                    ->options([
                        'donation' => 'Donation',
                        'membership' => 'Membership',
                    ])
                    ->required(),
                TextInput::make('project')
                    ->required(),
                TextInput::make('amount')
                    ->required()
                    ->numeric(),
                TextInput::make('method')
                    ->required()
                    ->default('upi'),
                TextInput::make('utr')
                    ->label('UTR')
                    ->maxLength(64),
                Select::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'paid' => 'Paid',
                        'rejected' => 'Rejected',
                        'failed' => 'Failed',
                    ])
                    ->required()
                    ->default('pending'),
                TextInput::make('receipt_no')
                    ->required(),
                TextInput::make('gateway')
                    ->required()
                    ->default('upi_qr'),
                Textarea::make('note')
                    ->default(null)
                    ->columnSpanFull(),
                DateTimePicker::make('paid_at'),
                DateTimePicker::make('approved_at'),
            ]);
    }
}
