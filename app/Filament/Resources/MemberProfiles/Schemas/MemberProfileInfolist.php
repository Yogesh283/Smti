<?php

namespace App\Filament\Resources\MemberProfiles\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class MemberProfileInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('user.name')
                    ->label('Member'),
                TextEntry::make('user.mobile')
                    ->label('Mobile'),
                TextEntry::make('member_code')
                    ->label('Member code')
                    ->copyable(),
                TextEntry::make('membership_status')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        'active' => 'Active',
                        'expired' => 'Expired',
                        default => 'Pending',
                    }),
                TextEntry::make('membership_amount')
                    ->label('Support ₹')
                    ->money('INR'),
                TextEntry::make('rank.name_hi')
                    ->label('Rank')
                    ->placeholder('सदस्य'),
                TextEntry::make('joined_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('photo_path')
                    ->placeholder('No photo'),
                TextEntry::make('kyc_verified_at')
                    ->dateTime()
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
