<?php

namespace App\Filament\Resources\NewsPosts\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class NewsPostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('title_hi')->label('Title (Hindi)')->required(),
            TextInput::make('title_en')->label('Title (English)'),
            TextInput::make('category_hi')->label('Category (Hindi)'),
            TextInput::make('category_en')->label('Category (English)'),
            Textarea::make('body_hi')->label('Body (Hindi)')->required()->rows(6)->columnSpanFull(),
            Textarea::make('body_en')->label('Body (English)')->rows(6)->columnSpanFull(),
            FileUpload::make('image_path')->disk('public')->directory('news')->image()->visibility('public'),
            Toggle::make('is_published')->default(false),
            DateTimePicker::make('published_at')->default(now()),
            TextInput::make('sort_order')->numeric()->default(0),
        ]);
    }
}
