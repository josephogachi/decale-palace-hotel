<?php

namespace App\Filament\Resources\ConferenceHallResource\Pages;
use App\Filament\Resources\ConferenceHallResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditConferenceHall extends EditRecord
{
    protected static string $resource = ConferenceHallResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
