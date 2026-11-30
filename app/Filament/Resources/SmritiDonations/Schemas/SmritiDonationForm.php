<?php

namespace App\Filament\Resources\SmritiDonations\Schemas;

use App\Models\Project;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class SmritiDonationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('departed_name')->label('Departed name')->required(),
            TextInput::make('donor_name')->label('Donor name')->required(),
            FileUpload::make('donor_photo_path')->disk('public')->directory('smriti')->image()->visibility('public'),
            Select::make('kind')
                ->options(['cash' => 'Cash', 'item' => 'Item'])
                ->required()
                ->default('cash')
                ->live(),
            TextInput::make('amount')->numeric()->visible(fn (Get $get) => $get('kind') === 'cash'),
            TextInput::make('item_name')->visible(fn (Get $get) => $get('kind') === 'item'),
            Textarea::make('item_detail')->visible(fn (Get $get) => $get('kind') === 'item')->columnSpanFull(),
            TextInput::make('item_estimated_value')->numeric()->label('Estimated value (not added to cash totals)')->visible(fn (Get $get) => $get('kind') === 'item'),
            FileUpload::make('item_photo_path')->disk('public')->directory('smriti-items')->image()->visibility('public')->visible(fn (Get $get) => $get('kind') === 'item'),
            Select::make('project_slug')
                ->label('Project')
                ->options(fn () => Project::query()->ordered()->pluck('title_hi', 'slug')->all())
                ->searchable(),
            TextInput::make('receipt_no')->label('Receipt no'),
            Textarea::make('description')->columnSpanFull(),
            DatePicker::make('donated_on')->default(now()),
            Toggle::make('is_public')->default(true),
        ]);
    }
}
