<?php

namespace App\Filament\Resources\Payments\Schemas;

use App\Models\Project;
use App\Services\ReceiptSerialService;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PaymentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('कैश / मैनुअल रसीद (दान एंट्री)')
                ->description('जब कोई नकद दान देकर चला जाए — यहाँ नाम–राशि भरें। सेव होते ही वेबसाइट डोनर लिस्ट में दिखेगा और रसीद बन जाएगी।')
                ->columns(2)
                ->schema([
                    TextInput::make('donor_name')
                        ->label('दाता का नाम')
                        ->placeholder('उदा.: योगेश शर्मा')
                        ->required()
                        ->maxLength(120),
                    TextInput::make('donor_mobile')
                        ->label('मोबाइल नंबर')
                        ->tel()
                        ->placeholder('10 अंक')
                        ->required()
                        ->maxLength(15),
                    TextInput::make('amount')
                        ->label('दान राशि (₹)')
                        ->numeric()
                        ->default(0)
                        ->minValue(0)
                        ->placeholder('उदा.: 1100 — सिर्फ वस्तु हो तो 0'),
                    TextInput::make('donated_items')
                        ->label('दान की वस्तु')
                        ->placeholder('उदा.: सीमेंट 10 बोरी, ईंट 500')
                        ->maxLength(255)
                        ->helperText('नकद के अलावा जो भी दिया — सीमेंट, ईंट, या कुछ और। खाली छोड़ सकते हैं।')
                        ->columnSpanFull(),
                    DatePicker::make('donated_on')
                        ->label('दान की तारीख')
                        ->required()
                        ->default(now()),
                    Select::make('project')
                        ->label('किस काम के लिए दान')
                        ->options(fn () => Project::query()->ordered()->pluck('title_hi', 'slug')->all())
                        ->default('ram-mandir')
                        ->required()
                        ->searchable(),
                    Select::make('method')
                        ->label('पैसे कैसे मिले')
                        ->options([
                            'cash' => 'नकद (Cash)',
                            'upi' => 'UPI',
                            'bank' => 'बैंक ट्रांसफर',
                            'cheque' => 'चेक',
                            'other' => 'अन्य',
                        ])
                        ->default('cash')
                        ->required(),
                    TextInput::make('receipt_no')
                        ->label('रसीद नंबर')
                        ->required()
                        ->default(fn () => (string) app(ReceiptSerialService::class)->nextNumber())
                        ->helperText('खाली छोड़ने की जरूरत नहीं — अगला नंबर अपने आप आता है। पुरानी बुक का नंबर हो तो बदल सकते हैं।')
                        ->rules([
                            function () {
                                return function (string $attribute, $value, $fail) {
                                    $ignore = request()->route('record');
                                    $id = is_object($ignore) ? $ignore->id : (is_numeric($ignore) ? (int) $ignore : null);
                                    if (! app(ReceiptSerialService::class)->assertUnique((string) $value, $id)) {
                                        $fail('यह रसीद नंबर पहले से इस्तेमाल हो चुका है।');
                                    }
                                };
                            },
                        ]),
                    Toggle::make('show_on_donor_list')
                        ->label('वेबसाइट डोनर लिस्ट में दिखाएँ')
                        ->default(true)
                        ->inline(false),
                ]),

            Section::make('अतिरिक्त जानकारी (ज़रूरी नहीं)')
                ->description('पता / फोटो वैकल्पिक हैं।')
                ->columns(2)
                ->collapsed()
                ->schema([
                    Textarea::make('donor_address')
                        ->label('पता')
                        ->rows(2)
                        ->columnSpanFull(),
                    FileUpload::make('donor_photo_path')
                        ->label('दाता की फोटो')
                        ->disk('public')
                        ->directory('donors')
                        ->image()
                        ->visibility('public'),
                    Toggle::make('show_photo_public')
                        ->label('फोटो वेबसाइट पर दिखाएँ')
                        ->default(true)
                        ->inline(false),
                    Toggle::make('show_mobile_public')
                        ->label('मोबाइल वेबसाइट पर दिखाएँ')
                        ->default(false)
                        ->inline(false),
                    Textarea::make('note')
                        ->label('नोट / टिप्पणी')
                        ->rows(2)
                        ->columnSpanFull(),
                ]),

            // Hidden technical defaults — kept for edit of old online rows
            Select::make('source')
                ->options([
                    'physical' => 'Physical / Manual',
                    'online' => 'Online',
                ])
                ->default('physical')
                ->required()
                ->hiddenOn('create'),
            Select::make('status')
                ->options([
                    'paid' => 'Paid',
                    'pending' => 'Pending',
                    'rejected' => 'Rejected',
                    'failed' => 'Failed',
                ])
                ->default('paid')
                ->required()
                ->hiddenOn('create'),
            TextInput::make('type')->default('donation')->required()->hidden(),
            TextInput::make('gateway')->default('manual')->required()->hidden(),
            TextInput::make('utr')->label('UTR')->maxLength(64)->hiddenOn('create'),
            Select::make('user_id')
                ->relationship('user', 'name')
                ->searchable()
                ->nullable()
                ->hiddenOn('create'),
        ]);
    }
}
