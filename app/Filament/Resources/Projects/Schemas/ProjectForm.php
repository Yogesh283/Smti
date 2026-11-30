<?php

namespace App\Filament\Resources\Projects\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ProjectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('slug')->required()->maxLength(60)->unique(ignoreRecord: true),
            TextInput::make('sort_order')->numeric()->required()->default(0),
            TextInput::make('title_hi')->label('Title (Hindi)')->required(),
            TextInput::make('title_en')->label('Title (English)')->required(),
            TextInput::make('lead_hi')->label('Lead (Hindi)'),
            TextInput::make('lead_en')->label('Lead (English)'),
            Textarea::make('summary_hi')->label('Summary (Hindi)')->rows(3)->columnSpanFull(),
            Textarea::make('summary_en')->label('Summary (English)')->rows(3)->columnSpanFull(),
            Textarea::make('detail_hi')->label('Detail (Hindi)')->rows(5)->columnSpanFull(),
            Textarea::make('detail_en')->label('Detail (English)')->rows(5)->columnSpanFull(),
            Textarea::make('progress_hi')->label('Progress (Hindi)')->rows(3)->columnSpanFull(),
            Textarea::make('progress_en')->label('Progress (English)')->rows(3)->columnSpanFull(),
            FileUpload::make('image_path')
                ->label('Photo')
                ->disk('public')
                ->directory('projects')
                ->image()
                ->visibility('public'),
            TextInput::make('color')->default('#0b3f91'),
            Select::make('status')
                ->options([
                    'running' => 'Running',
                    'upcoming' => 'Upcoming',
                    'preparation' => 'Preparation',
                ])
                ->required()
                ->default('preparation'),
            Toggle::make('show_donate')->label('Show Donate button (Running only)')->default(false),
            Toggle::make('is_active')->default(true),
            Toggle::make('is_public')->default(true),
        ]);
    }
}
