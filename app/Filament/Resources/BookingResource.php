<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BookingResource\Pages;
use App\Models\Booking;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;

class BookingResource extends Resource
{
    protected static ?string $model = Booking::class;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-calendar-days';
    protected static string | \UnitEnum | null $navigationGroup = 'Hotel Management';

    public static function form(Schema $schema): Schema
    {
        // Removed 'Section' to prevent "Class not found"
        return $schema->schema([
            TextInput::make('guest_name')->required()->label('Full Name'),
            TextInput::make('guest_email')->email()->required(),
            Select::make('status')
                ->options([
                    'pending' => 'Pending',
                    'confirmed' => 'Confirmed',
                    'cancelled' => 'Cancelled',
                ])
                ->default('pending')
                ->required(),
            DatePicker::make('check_in')->required()->native(false),
            DatePicker::make('check_out')->required()->native(false),
            TextInput::make('total_price')->numeric()->prefix('KES'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                // Clicking the name handles the "View/Edit" functionality
                TextColumn::make('guest_name')
                    ->label('Guest Details')
                    ->description(fn (Booking $record): string => $record->guest_email)
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->color('primary')
                    ->url(fn (Booking $record): string => Pages\EditBooking::getUrl(['record' => $record])),

                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'warning',
                        'confirmed' => 'success',
                        'cancelled' => 'danger',
                        default => 'gray',
                    }),

                TextColumn::make('check_in')
                    ->date('M d, Y')
                    ->label('Stay Date'),

                // Attractive "Action" link since the real buttons are broken
                TextColumn::make('id')
                    ->label('Actions')
                    ->formatStateUsing(fn () => 'View / Edit')
                    ->color('info')
                    ->url(fn (Booking $record): string => Pages\EditBooking::getUrl(['record' => $record])),
            ])
            ->filters([])
            ->actions([]) // Keep empty to prevent EditAction crash
            ->bulkActions([]); // Keep empty to prevent BulkAction crash
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBookings::route('/'),
            'create' => Pages\CreateBooking::route('/create'),
            'edit' => Pages\EditBooking::route('/{record}/edit'),
        ];
    }
}