<?php

namespace App\Filament\Resources\Quotes;

use App\Filament\Resources\Quotes\Pages\ListQuotes;
use App\Models\Quote;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class QuoteResource extends Resource
{
    protected static ?string $model = Quote::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Quote';

    public static function canCreate(): bool { return false; }

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('id')->sortable(),
            TextColumn::make('client.first_name')
                ->label('Client')
                ->formatStateUsing(fn ($state, $record) => "{$record->client->first_name} {$record->client->last_name}")
                ->searchable(),
            TextColumn::make('vehicle.make')
                ->label('Vehicle')
                ->formatStateUsing(fn ($state, $record) => "{$record->vehicle->make} {$record->vehicle->model} ({$record->vehicle->year})"),
            TextColumn::make('status')->badge()
                ->color(fn (string $state): string => match ($state) {
                    'offered'  => 'info',
                    'accepted' => 'success',
                    'expired'  => 'danger',
                    default    => 'gray',
                }),
            TextColumn::make('offers_count')->counts('offers')->label('Offers'),
            TextColumn::make('expires_at')->dateTime()->sortable(),
            TextColumn::make('created_at')->dateTime()->sortable(),
        ])->actions([
            Action::make('download_pdf')
                ->label('Download PDF')
                ->icon('heroicon-o-arrow-down-tray')
                ->url(fn ($record) => route('api.quotes.pdf', $record->public_id))
                ->openUrlInNewTab(),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListQuotes::route('/'),
        ];
    }
}
