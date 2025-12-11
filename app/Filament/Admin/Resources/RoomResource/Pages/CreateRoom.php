<?php

namespace App\Filament\Admin\Resources\RoomResource\Pages;

use App\Filament\Admin\Resources\RoomResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use App\Models\RoomImage;

class CreateRoom extends CreateRecord
{
    protected static string $resource = RoomResource::class;
    
    protected function afterCreate(): void
    {
        if ($this->record->image) {
            // Remove "room-images/" prefix
            $filename = str_replace('room-images/', '', $this->record->image);

            RoomImage::create([
                'room_id' => $this->record->id,
                'image_path' => $filename,
            ]);
        }
    }

}
