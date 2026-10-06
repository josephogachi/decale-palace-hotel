<?php

namespace App\Filament\Resources\RoomResource\Pages;

use App\Filament\Resources\RoomResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateRoom extends CreateRecord
{
    protected static string $resource = RoomResource::class;
    
    // Optional: Redirect back to the list after creating a room instead of staying on the edit page
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}