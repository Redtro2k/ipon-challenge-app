<?php

namespace App\Filament\Resources\Loans\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class LoanForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_id')
                    ->relationship('user', 'name')
                    ->default(auth()->id()),
                Select::make('category_id')
                    ->relationship('category', 'name')
                    ->required(),
                TextInput::make('lender')
                    ->required(),
                TextInput::make('principal_amount')
                    ->prefix('₱')
                    ->required()
                    ->numeric(),
                TextInput::make('interest_amount')
                    ->prefix('₱')
                    ->numeric(),
                Radio::make('status')
                    ->inline()
                    ->inlineLabel(false)
                    ->options([
                        'incomplete' => 'Incomplete',
                        'completed' => 'Completed',
                    ]),
                TextInput::make('payment_frequency')
                    ->required()
                    ->default('monthly'),
                DatePicker::make('start_date')
                    ->native(false)
                    ->required(),
                DatePicker::make('due_date')
                    ->native(false)
                    ->required(),
                Textarea::make('remarks')
                    ->columnSpanFull(),
            ]);
    }
}
