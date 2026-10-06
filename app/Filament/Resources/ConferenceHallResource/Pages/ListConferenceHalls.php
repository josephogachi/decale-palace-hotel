<?php

namespace App\Filament\Resources\ConferenceHallResource\Pages;
use App\Filament\Resources\ConferenceHallResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListConferenceHalls extends ListRecords
{
    protected static string $resource = ConferenceHallResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
