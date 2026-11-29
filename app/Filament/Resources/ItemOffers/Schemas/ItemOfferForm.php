<?php

namespace App\Filament\Resources\ItemOffers\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class ItemOfferForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_id')
                    ->relationship('user', 'name')
                    ->required(),
                Textarea::make('items_text')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('purpose')
                    ->default(null),
                TextInput::make('quantity_note')
                    ->default(null),
                TextInput::make('status')
                    ->required()
                    ->default('pending'),
                TextInput::make('whatsapp_status')
                    ->default(null),
                DateTimePicker::make('whatsapp_sent_at'),
                TextInput::make('whatsapp_error')
                    ->default(null),
            ]);
    }
}
