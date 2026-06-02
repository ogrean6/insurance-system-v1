<?php

namespace App\Filament\Resources\Clients\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ClientForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('first_name')
                    ->required(),
                TextInput::make('last_name')
                    ->required(),
                TextInput::make('national_id_number')
                    ->required(),
                TextInput::make('email')
                    ->label('Email address')
                    ->email()
                    ->required(),
                TextInput::make('phone')
                    ->tel()
                    ->required(),
                TextInput::make('street')
                    ->required(),
                TextInput::make('street_number')
                    ->required(),
                TextInput::make('city')
                    ->required(),
                TextInput::make('county')
                    ->required(),
                TextInput::make('postal_code')
                    ->required(),
            ]);
    }
}
