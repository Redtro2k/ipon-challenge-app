<?php

namespace App\Filament\Resources\Loans\RelationManagers;

use App\Filament\Resources\Expenses\Schemas\ExpensesForm;
use Filament\Actions\AssociateAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\DissociateAction;
use Filament\Actions\DissociateBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ReplicateAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\Summarizers\Sum;
use Filament\Tables\Columns\Summarizers\Summarizer;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class LoanPaymentRelationManager extends RelationManager
{
    protected static string $relationship = 'loanPayment';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('balance')
                    ->required()
                    ->maxLength(255),
                Hidden::make('user_id')
                    ->default(auth()->id()),
                Select::make('expenses_id')
                    ->relationship('expenses', 'title')
                    ->createOptionForm(fn($form) => ExpensesForm::configure($form))
            ]);
    }

    public function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('balance')->money('PHP', 1),
                TextEntry::make('expenses.amount')
                    ->label('Paid')
                    ->money('PHP', 1),
                TextEntry::make('expenses.status')
                    ->badge()
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('balance')
            ->columns([
                TextColumn::make('balance')
                    ->money('PHP', 1)
                    ->sortable(),
                IconColumn::make('expenses_exists')
                    ->exists('expenses')
            ])
            ->filters([
                //
            ])
            ->headerActions([
                CreateAction::make(),
                AssociateAction::make(),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make()->hidden(fn($record) => $record->expenses()->exists()),
                ReplicateAction::make()
                    ->hidden(fn($record) => $record->expenses()->exists())
            ])
            ->toolbarActions([
                BulkActionGroup::make([
//                    DissociateBulkAction::make(),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
