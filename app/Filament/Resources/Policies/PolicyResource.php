<?php

namespace App\Filament\Resources\Policies;

use App\Filament\Resources\Policies\Pages\ListPolicies;
use App\Models\Policy;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PolicyResource extends Resource
{
    protected static ?string $model = Policy::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Policy';

    public static function canCreate(): bool { return false; }

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('policy_number')->searchable()->sortable(),
            TextColumn::make('client.first_name')
                ->label('Client')
                ->formatStateUsing(fn ($state, $record) => "{$record->client->first_name} {$record->client->last_name}")
                ->searchable(),
            TextColumn::make('vehicle.make')
                ->label('Vehicle')
                ->formatStateUsing(fn ($state, $record) => "{$record->vehicle->make} {$record->vehicle->model}"),
            TextColumn::make('offer.package_name')->label('Package'),
            TextColumn::make('status')->badge()
                ->color(fn (string $state): string => match ($state) {
                    'active'    => 'success',
                    'expired'   => 'warning',
                    'cancelled' => 'danger',
                }),
            TextColumn::make('issued_at')->dateTime()->sortable(),
            TextColumn::make('valid_from')->date(),
            TextColumn::make('valid_until')->date(),
        ])->actions([
            Action::make('download_pdf')
                ->label('Download PDF')
                ->icon('heroicon-o-arrow-down-tray')
                ->url(fn ($record) => route('api.policies.pdf', $record->public_id))
                ->openUrlInNewTab(),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPolicies::route('/'),
        ];
    }
}
