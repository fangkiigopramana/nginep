<?php

namespace App\Filament\Resources\Testimonials\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Mokhosh\FilamentRating\Components\Rating;

class TestimonialForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->columnSpanFull(),
                Select::make('boarding_house_id')
                    ->relationship('boardingHouse', 'name')
                    ->searchable()
                    ->required(),
                Rating::make('rating')
                    ->required(),
                Textarea::make('content')
                    ->required(),
                FileUpload::make('photo')
                    ->image()
                    ->disk('public')
                    ->visibility('public')
                    ->directory('testimonials'),
            ]);
    }
}
