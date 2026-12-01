<?php

namespace App\Filament\Resources\FundExpenses\Schemas;

use App\Models\FundExpense;
use App\Models\Project;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class FundExpenseForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('खर्च लिखें')
                ->description('सिर्फ 3 बातें भरें: कब, कितना, किस काम में। बाकी वैकल्पिक है।')
                ->columns(2)
                ->schema([
                    DatePicker::make('spent_on')
                        ->label('खर्च की तारीख')
                        ->required()
                        ->default(now()),
                    TextInput::make('amount')
                        ->label('खर्च राशि (₹)')
                        ->numeric()
                        ->required()
                        ->minValue(1)
                        ->placeholder('उदा.: 5000'),
                    TextInput::make('purpose')
                        ->label('किस काम में खर्च हुआ')
                        ->required()
                        ->maxLength(255)
                        ->placeholder('उदा.: सीमेंट खरीदा — राम मंदिर')
                        ->columnSpanFull()
                        ->helperText('एक छोटी सी लाइन में लिखें: क्या खरीदा / कहाँ दिया।'),
                    TextInput::make('serial_no')
                        ->label('सीरियल नंबर')
                        ->numeric()
                        ->required()
                        ->default(fn () => FundExpense::nextSerial())
                        ->unique(ignoreRecord: true)
                        ->helperText('अपने आप भर जाता है — बदलने की जरूरत नहीं।'),
                    Select::make('project_slug')
                        ->label('किस प्रोजेक्ट से जुड़ा (वैकल्पिक)')
                        ->options(fn () => Project::query()->ordered()->pluck('title_hi', 'slug')->all())
                        ->searchable()
                        ->placeholder('चुनें… या खाली छोड़ें'),
                    Textarea::make('note')
                        ->label('और डिटेल (वैकल्पिक)')
                        ->placeholder('बिल नंबर, दुकान का नाम, आदि')
                        ->rows(2)
                        ->columnSpanFull(),
                ]),
        ]);
    }
}
