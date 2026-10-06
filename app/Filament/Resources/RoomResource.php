<?php

namespace App\Filament\Resources;

use App\Filament\Resources\RoomResource\Pages;
use App\Models\Room;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Filament\Tables; // Wildcard import for all table actions/columns
use App\Filament\Resources\RoomResource\RelationManagers;

// Form Components
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Toggle;

class RoomResource extends Resource
{
    protected static ?string $model = Room::class;

    public static function getNavigationIcon(): string | \BackedEnum | null
    {
        return 'heroicon-o-rectangle-stack';
    }

    public static function getNavigationGroup(): string | \UnitEnum | null
    {
        return 'Hotel Management';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Room Details & Pricing')
                ->description('Manage room names and the psychological "Price Drop" triggers.')
                ->schema([ 
                    TextInput::make('name')
                        ->required()
                        ->maxLength(255)
                        ->placeholder('e.g., The Grand Ballroom Suite')
                        ->columnSpanFull(),

                    TextInput::make('previous_price_per_night')
                        ->label('Original Price (Strikethrough)')
                        ->numeric()
                        ->prefix('KSh')
                        ->placeholder('30000')
                        ->helperText('This shows as a stroked-out price to attract clients.'),

                    TextInput::make('price_per_night')
                        ->label('Current Promo Price')
                        ->required()
                        ->numeric()
                        ->prefix('KSh')
                        ->placeholder('25000')
                        ->live(onBlur: true)
                        ->helperText(function (Get $get) {
                            $price = $get('price_per_night');
                            if (!$price) return 'Enter a price to see USD conversion.';
                            
                            $usd = number_format($price / 132, 2);
                            return "Live Frontend Preview: Approx $$usd per night.";
                        }),

                    RichEditor::make('description')
                        ->columnSpanFull()
                        ->toolbarButtons([
                            'bold', 'italic', 'bulletList', 'orderedList', 'h3',
                        ]),
                ])->columns(2),

            Section::make('Media & Dynamic Amenities')
                ->description('Upload images and define features that appear on the dark hover overlay.')
                ->schema([ 
                    FileUpload::make('images')
                        ->multiple()
                        ->directory('room-images')
                        ->image()
                        ->reorderable()
                        ->appendFiles()
                        ->panelLayout('grid')
                        ->columnSpanFull(),

                    TagsInput::make('amenities')
                        ->label('Room Amenities')
                        ->placeholder('e.g., WiFi, Smart TV, Mini Fridge')
                        ->helperText('Type an amenity and press Enter. These will appear on the room card hover.')
                        ->separator(',')
                        ->columnSpanFull(),

                    Toggle::make('is_featured')
                        ->label('Feature on Homepage')
                        ->default(true),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('images')
                    ->stacked()
                    ->circular()
                    ->limit(3),
                    
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),
                    
                Tables\Columns\TextColumn::make('price_per_night')
                    ->label('Current Price')
                    ->money('KES') 
                    ->sortable()
                    ->description(fn (Room $record): string => 
                        $record->previous_price_per_night 
                            ? "Was KSh " . number_format($record->previous_price_per_night) 
                            : ""
                    ),
                    
                Tables\Columns\IconColumn::make('is_featured')
                    ->boolean()
                    ->label('Featured'),
            ])
            ->filters([
                //
            ])
            ->actions([
                // Disabled temporarily due to missing vendor classes
                // Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                // Disabled temporarily due to missing vendor classes
                /*
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
                */
            ]);
    }
   public static function getRelations(): array
    {
        return [
            RelationManagers\UnitsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRooms::route('/'),
            'create' => Pages\CreateRoom::route('/create'),
            'edit' => Pages\EditRoom::route('/{record}/edit'),
        ];
    }
}