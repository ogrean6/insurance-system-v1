<?php

namespace App\Filament\Resources\Vehicles;

use App\Filament\Resources\Vehicles\Pages\CreateVehicle;
use App\Filament\Resources\Vehicles\Pages\EditVehicle;
use App\Filament\Resources\Vehicles\Pages\ListVehicles;
use App\Models\Vehicle;
use BackedEnum;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class VehicleResource extends Resource
{
    protected static ?string $model = Vehicle::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Vehicle';

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            Select::make('client_id')
                ->relationship('client', 'first_name')
                ->getOptionLabelFromRecordUsing(fn ($record) => "{$record->first_name} {$record->last_name}")
                ->searchable()
                ->preload()
                ->required(),
            TextInput::make('make')->required()->maxLength(100),
            TextInput::make('model')->required()->maxLength(100),
            TextInput::make('year')->integer()->required()
                ->minValue(1900)->maxValue(now()->year),
            TextInput::make('chassis_number')->required()->maxLength(17)
                ->unique(ignoreRecord: true),
            TextInput::make('engine_displacement_cc')->integer()->nullable(),
            Select::make('fuel_type')
                ->options([
                    'petrol'   => 'Petrol',
                    'diesel'   => 'Diesel',
                    'hybrid'   => 'Hybrid',
                    'electric' => 'Electric',
                ])->required(),
            TextInput::make('estimated_value')->numeric()->required(),
            DatePicker::make('purchase_date')->required(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('client.first_name')
                ->label('Client')
                ->formatStateUsing(fn ($state, $record) => "{$record->client->first_name} {$record->client->last_name}")
                ->searchable()->sortable(),
            TextColumn::make('make')->sortable()->searchable(),
            TextColumn::make('model')->sortable()->searchable(),
            TextColumn::make('year')->sortable(),
            TextColumn::make('chassis_number')->searchable(),
            TextColumn::make('fuel_type')->badge(),
            TextColumn::make('estimated_value')->money('RON')->sortable(),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListVehicles::route('/'),
            'create' => CreateVehicle::route('/create'),
            'edit' => EditVehicle::route('/{record}/edit'),
        ];
    }
}
