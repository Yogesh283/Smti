<?php

namespace App\Filament\Resources\ItemOffers\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class ItemOfferInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('user.name')
                    ->label('User'),
                TextEntry::make('items_text')
                    ->columnSpanFull(),
                TextEntry::make('purpose')
                    ->placeholder('-'),
                TextEntry::make('quantity_note')
                    ->placeholder('-'),
                TextEntry::make('status'),
                TextEntry::make('whatsapp_status')
                    ->placeholder('-'),
                TextEntry::make('whatsapp_sent_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('whatsapp_error')
                    ->placeholder('-'),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
