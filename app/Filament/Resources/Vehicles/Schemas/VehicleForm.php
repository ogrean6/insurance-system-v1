<?php

namespace App\Filament\Resources\Vehicles\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class VehicleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('client_id')
                    ->relationship('client', 'id')
                    ->required(),
                TextInput::make('make')
                    ->required(),
                TextInput::make('model')
                    ->required(),
                TextInput::make('year')
                    ->required()
                    ->numeric(),
                TextInput::make('chassis_number')
                    ->required(),
                TextInput::make('engine_displacement_cc')
                    ->numeric(),
                TextInput::make('fuel_type')
                    ->required(),
                TextInput::make('estimated_value')
                    ->required()
                    ->numeric(),
                DatePicker::make('purchase_date')
                    ->required(),
            ]);
    }
}
