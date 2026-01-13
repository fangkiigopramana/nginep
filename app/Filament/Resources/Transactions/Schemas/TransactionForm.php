<?php

namespace App\Filament\Resources\Transactions\Schemas;

use Carbon\Carbon;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class TransactionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('code')
                    ->default(function () {
                        return 'TRC' . Carbon::now()->format('YmdHis') . random_int(10, 99);
                    })
                    ->disabled()
                    ->dehydrated(false)
                    ->label('Transaction Code'),
                Select::make('boarding_house_id')
                    ->relationship('boardingHouse', 'name')
                    ->required(),
                Select::make('room_id')
                    ->relationship('room', 'name')
                    ->required(),
                TextInput::make('name')
                    ->label('Customer Name')
                    ->required(),
                TextInput::make('email')
                    ->label('Email address')
                    ->email()
                    ->required(),
                TextInput::make('phone_number')
                    ->tel()
                    ->required(),
                Select::make('payment_method')
                    ->options(['down_payment' => 'Down payment', 'full_payment' => 'Full payment']),
                Select::make('payment_status')
                    ->options([
                        'pending' => 'Pending',
                        'paid' => 'Paid',
                    ]),
                DatePicker::make('start_date')
                    ->required(),
                TextInput::make('duration')
                    ->required()
                    ->numeric(),
                TextInput::make('total_amount')
                    ->prefix('IDR')
                    ->numeric(),
                DatePicker::make('transaction_date'),
            ]);
    }
}
