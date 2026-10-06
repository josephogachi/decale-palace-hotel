<?php

namespace App\Filament\Resources\RoomResource\RelationManagers;

use Filament\Forms;
use Filament\Schemas\Schema;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\SelectColumn;

// THE FIX: Using the correct V5 Action namespaces!
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;

class UnitsRelationManager extends RelationManager
{
    protected static string $relationship = 'units';

    protected static ?string $recordTitleAttribute = 'room_number';
    
    protected static ?string $title = 'Physical Room Units';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Forms\Components\TextInput::make('room_number')
                ->label('Room Number / Name')
                ->placeholder('e.g. 201')
                ->required()
                ->maxLength(255),
                
            Forms\Components\Select::make('status')
                ->options([
                    'available' => 'Available',
                    'maintenance' => 'Maintenance',
                    'out_of_order' => 'Out of Order',
                ])
                ->default('available')
                ->required(),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('room_number')
            ->columns([
                TextColumn::make('room_number')
                    ->label('Room Number')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),
                    
                SelectColumn::make('status')
                    ->options([
                        'available' => 'Available',
                        'maintenance' => 'Maintenance',
                        'out_of_order' => 'Out of Order',
                    ])
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                CreateAction::make()
                    ->label('Add Single Unit'),
                    
                Action::make('bulk_add')
                    ->label('Bulk Add Units')
                    ->icon('heroicon-o-squares-plus')
                    ->color('success')
                    ->form([
                        Forms\Components\Textarea::make('room_numbers')
                            ->label('Room Numbers')
                            ->placeholder('e.g., 201, 202, 203, 204')
                            ->helperText('Enter multiple room numbers separated by commas.')
                            ->required(),
                    ])
                    ->action(function (array $data, $livewire) {
                        $numbers = array_map('trim', explode(',', $data['room_numbers']));
                        
                        foreach ($numbers as $number) {
                            if (!empty($number)) {
                                $livewire->getOwnerRecord()->units()->firstOrCreate(
                                    ['room_number' => $number],
                                    ['status' => 'available']
                                );
                            }
                        }
                    }),
            ])
            ->actions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}