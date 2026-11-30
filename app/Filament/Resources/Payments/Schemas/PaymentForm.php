<?php

namespace App\Filament\Resources\Payments\Schemas;

use App\Models\Project;
use App\Services\ReceiptSerialService;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class PaymentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('source')
                    ->label('Entry type')
                    ->options([
                        'online' => 'Online',
                        'physical' => 'Physical / Manual receipt',
                    ])
                    ->required()
                    ->default('physical'),
                Select::make('user_id')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->nullable(),
                TextInput::make('donor_name')->required(),
                TextInput::make('donor_mobile')->tel()->required(),
                Textarea::make('donor_address')->required()->columnSpanFull(),
                FileUpload::make('donor_photo_path')
                    ->label('Donor photo')
                    ->disk('public')
                    ->directory('donors')
                    ->image()
                    ->visibility('public'),
                Select::make('type')
                    ->options(['donation' => 'Donation'])
                    ->required()
                    ->default('donation'),
                Select::make('project')
                    ->label('Project')
                    ->options(fn () => Project::query()->ordered()->pluck('title_hi', 'slug')->all())
                    ->required()
                    ->searchable(),
                TextInput::make('amount')->required()->numeric()->minValue(1),
                TextInput::make('method')->required()->default('cash'),
                TextInput::make('utr')->label('UTR')->maxLength(64),
                TextInput::make('receipt_no')
                    ->label('Receipt no (physical: enter real number)')
                    ->required()
                    ->helperText('Online auto starts at 201 after approval. Physical: enter printed number. Soft-deleted numbers stay reserved.')
                    ->rules([
                        function () {
                            return function (string $attribute, $value, $fail) {
                                $ignore = request()->route('record');
                                $id = is_object($ignore) ? $ignore->id : (is_numeric($ignore) ? (int) $ignore : null);
                                if (! app(ReceiptSerialService::class)->assertUnique((string) $value, $id)) {
                                    $fail('This receipt number is already used.');
                                }
                            };
                        },
                    ]),
                Select::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'paid' => 'Paid',
                        'rejected' => 'Rejected',
                        'failed' => 'Failed',
                    ])
                    ->required()
                    ->default('paid'),
                DatePicker::make('donated_on')->default(now()),
                DateTimePicker::make('paid_at')->default(now()),
                Toggle::make('show_on_donor_list')->label('Show on public donor list')->default(true),
                Toggle::make('show_mobile_public')->label('Show mobile publicly')->default(false),
                Toggle::make('show_photo_public')->label('Show photo publicly')->default(false),
                Textarea::make('note')->label('Remarks')->columnSpanFull(),
                TextInput::make('gateway')->default('manual')->required(),
            ]);
    }
}
