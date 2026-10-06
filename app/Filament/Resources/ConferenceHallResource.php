<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ConferenceHallResource\Pages;
use App\Models\ConferenceHall;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Schemas\Schema;
use BackedEnum;

class ConferenceHallResource extends Resource
{
    protected static ?string $model = ConferenceHall::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-presentation-chart-bar';

    protected static ?string $navigationLabel = 'Conference Halls';

    public static function form(Schema $form): Schema
    {
        return $form
            ->components([
                // We use the absolute path to the Section component in the new Schema engine
                \Filament\Schemas\Components\Section::make('Hall Information')
                    ->schema([
                        \Filament\Forms\Components\TextInput::make('name')
                            ->required()
                            ->maxLength(255),
                        
                        \Filament\Forms\Components\TextInput::make('capacity')
                            ->numeric()
                            ->label('Max Guests'),

                       \Filament\Forms\Components\FileUpload::make('image_url')
    ->label('Hall Image')
    ->image() // This is the base validation
    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp', 'image/jpg']) // Explicitly allow these
    ->directory('conference-halls')
    ->visibility('public')
    ->imageEditor() // Optional: allows you to crop/resize
    ->required()
    ->columnSpanFull(),

                        \Filament\Forms\Components\TagsInput::make('features')
                            ->label('Amenities & Features')
                            ->placeholder('Add feature...')
                            ->columnSpanFull(),

                        \Filament\Forms\Components\Textarea::make('description')
                            ->rows(3)
                            ->nullable()
                            ->columnSpanFull(),

                        \Filament\Forms\Components\Toggle::make('is_active')
                            ->label('Visible on Website')
                            ->default(true),
                    ])->columns(2),
            ]);
    }

   public static function table(Tables\Table $table): Tables\Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image_url')
                    ->label('Photo')
                    ->circular(),
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('capacity')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\IconColumn::make('is_active')
                    ->label('Status')
                    ->boolean(),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active'),
            ])
            ->actions([
                // CHANGED: Using the new unified Action namespace
                \Filament\Actions\EditAction::make(),
            ])
            ->bulkActions([
                // CHANGED: Using the new unified Action namespace
                \Filament\Actions\BulkActionGroup::make([
                    \Filament\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }
    public static function getPages(): array
    {
        return [
            'index' => Pages\ListConferenceHalls::route('/'),
            'create' => Pages\CreateConferenceHall::route('/create'),
            'edit' => Pages\EditConferenceHall::route('/{record}/edit'),
        ];
    }
}