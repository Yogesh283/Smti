<?php

namespace App\Filament\Resources\MemberProfiles\Schemas;

use App\Models\MemberProfile;
use App\Models\MemberRank;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class MemberProfileForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_id')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->required()
                    ->helperText('Select the website user for this member ID'),
                Select::make('rank_id')
                    ->label('Special rank')
                    ->options(fn () => MemberRank::query()->where('is_active', true)->orderBy('sort_order')->pluck('name_hi', 'id'))
                    ->searchable()
                    ->nullable()
                    ->helperText('Admin assigns rank — it shows on the member ID card'),
                TextInput::make('member_code')
                    ->label('Member ID code')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->default(fn () => self::suggestCode())
                    ->helperText('Unique code — viewing/PDF never regenerates it'),
                Select::make('membership_status')
                    ->label('Membership status')
                    ->options([
                        'active' => 'Active',
                        'pending' => 'Pending',
                        'expired' => 'Expired',
                    ])
                    ->default('pending')
                    ->required(),
                TextInput::make('membership_amount')
                    ->label('Support amount (₹)')
                    ->numeric()
                    ->default(100)
                    ->minValue(1)
                    ->required(),
                DateTimePicker::make('joined_at')
                    ->label('Joining date')
                    ->default(now()),
                Toggle::make('admin_issued')
                    ->label('Issued by admin')
                    ->default(true),
                TextInput::make('headline')->maxLength(160),
                Textarea::make('about')->rows(3),
                TextInput::make('occupation')->maxLength(120),
                TextInput::make('city')->maxLength(80),
                TextInput::make('district')->maxLength(80),
                TextInput::make('state')->maxLength(80)->default('मध्य प्रदेश'),
                TextInput::make('address')->maxLength(255),
                FileUpload::make('photo_path')
                    ->label('Member photograph')
                    ->image()
                    ->disk('local')
                    ->directory('member-photos')
                    ->visibility('private')
                    ->maxSize(4096)
                    ->downloadable()
                    ->openable()
                    ->nullable()
                    ->dehydrateStateUsing(fn ($state) => is_array($state) ? (string) ($state[0] ?? '') : (string) ($state ?? ''))
                    ->formatStateUsing(fn ($state) => filled($state) ? $state : null)
                    ->helperText('Upload or replace ID photograph'),
                Hidden::make('aadhaar_last4')->default(''),
                DateTimePicker::make('kyc_verified_at')
                    ->default(now()),
            ]);
    }

    private static function suggestCode(): string
    {
        do {
            $code = 'SM'.now()->format('ym').random_int(1000, 9999);
        } while (MemberProfile::where('member_code', $code)->exists());

        return $code;
    }
}
