<?php

namespace App\Filament\Resources\BoardingHouses\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class BoardingHouseForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('Tabs')
                    ->tabs([
                        Tab::make('Informasi Utama')
                            ->schema([
                                FileUpload::make('thumbnail')
                                    ->image()
                                    ->directory('categories')
                                    ->disk('public')
                                    ->visibility('public')
                                    ->columnSpanFull(),
                                TextInput::make('name')
                                    ->required()
                                    ->columnSpanFull(),
                                Select::make('city_id')
                                    ->relationship('city', 'name')
                                    ->searchable(true)
                                    ->required(),
                                Select::make('category_id')
                                    ->relationship('category', 'name')
                                    ->required(),
                                RichEditor::make('description')
                                    ->required(),
                                TextInput::make('price')
                                    ->numeric()
                                    ->prefix('IDR')
                                    ->required(),
                                Textarea::make('address')
                                    ->required(),
                            ]),
                        Tab::make('Bonus')
                            ->schema([
                                Repeater::make('bonuses')
                                    ->relationship('bonuses')
                                    ->schema([
                                        FileUpload::make('image')
                                            ->image()
                                            ->disk('public')
                                            ->visibility('public')
                                            ->directory('bonuses'),
                                        TextInput::make('name')
                                            ->required(),
                                        Textarea::make('description')
                                            ->required(),
                                    ])
                            ]),
                        Tab::make('Kamar')
                            ->schema([
                                Repeater::make('rooms')
                                    ->relationship('rooms')
                                    ->schema([
                                        TextInput::make('name')
                                            ->required(),
                                        Select::make('room_type')
                                            ->options(config('data.room_type'))
                                            ->required(),
                                        TextInput::make('square_feet')
                                            ->numeric()
                                            ->required(),
                                        TextInput::make('capacity')
                                            ->numeric()
                                            ->required(),
                                        TextInput::make('price_monthly')
                                            ->prefix('IDR')
                                            ->numeric()
                                            ->required(),
                                        Toggle::make('is_available')
                                            ->required(),
                                        Repeater::make('images')
                                            ->relationship('images')
                                            ->schema([
                                                FileUpload::make('image')
                                                    ->disk('public')
                                                    ->visibility('public')
                                                    ->image()
                                                    ->directory('rooms'),
                                            ])
                                    ])
                            ]),
                    ])->columnSpan(2)
            ]);
    }
}
