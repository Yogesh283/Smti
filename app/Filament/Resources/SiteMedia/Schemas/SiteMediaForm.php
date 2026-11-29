<?php

namespace App\Filament\Resources\SiteMedia\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class SiteMediaForm
{
    public static function configure(Schema $schema): Schema
    {
        $isSlide = fn (Get $get): bool => in_array($get('type'), ['slider', 'banner'], true);

        return $schema
            ->components([
                Select::make('type')
                    ->options([
                        'slider' => 'Landing photo slider',
                        'gallery' => 'Gallery photo',
                        'banner' => 'Banner',
                        'video' => 'Video',
                    ])
                    ->required()
                    ->default('slider')
                    ->live(),
                TextInput::make('title')
                    ->label('Admin title')
                    ->maxLength(120),
                TextInput::make('badge_text')
                    ->label('Badge (Hindi)')
                    ->maxLength(160)
                    ->visible($isSlide),
                TextInput::make('badge_text_en')
                    ->label('Badge (English)')
                    ->maxLength(160)
                    ->visible($isSlide),
                TextInput::make('headline')
                    ->label('Headline (Hindi)')
                    ->maxLength(200)
                    ->visible($isSlide),
                TextInput::make('headline_en')
                    ->label('Headline (English)')
                    ->maxLength(200)
                    ->visible($isSlide),
                TextInput::make('subtitle')
                    ->label('Subtitle (Hindi)')
                    ->maxLength(300)
                    ->visible($isSlide),
                TextInput::make('subtitle_en')
                    ->label('Subtitle (English)')
                    ->maxLength(300)
                    ->visible($isSlide),
                TextInput::make('cta_text')
                    ->label('Button (Hindi)')
                    ->maxLength(80)
                    ->visible($isSlide),
                TextInput::make('cta_text_en')
                    ->label('Button (English)')
                    ->maxLength(80)
                    ->visible($isSlide),
                TextInput::make('cta_url')
                    ->label('Button link')
                    ->maxLength(255)
                    ->visible($isSlide),
                FileUpload::make('path')
                    ->label('Photo / video file')
                    ->disk('public')
                    ->directory('site-media')
                    ->visibility('public')
                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp', 'image/gif', 'video/mp4'])
                    ->maxSize(51200)
                    ->required(),
                TextInput::make('sort_order')
                    ->numeric()
                    ->default(0)
                    ->required(),
                Toggle::make('is_active')
                    ->label('Show on website')
                    ->default(true)
                    ->required(),
            ]);
    }
}
