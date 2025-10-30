<?php

namespace App\Filament\Resources\Expenses\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class ExpensesForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_id')
                    ->relationship('user', 'name')
                    ->required(),
                TextInput::make('title'),
                Select::make('category_id')
                    ->relationship('category', 'name')
                    ->required(),
                TextInput::make('reference')->nullable(),
                Radio::make('status')
                    ->options([
                        'pending' => 'pending',
                        'success' => 'success',
                        'rejected' => 'rejected',
                    ])
                    ->inline()
                    ->inlineLabel(false)
                ->required(),
                DateTimePicker::make('expense_date')
                    ->native(false)
                    ->required(),
                TextInput::make('amount')
                    ->prefix('₱')
                    ->required()
                    ->numeric(),
                Textarea::make('description')
                    ->columnSpanFull(),

            ]);
    }
}
