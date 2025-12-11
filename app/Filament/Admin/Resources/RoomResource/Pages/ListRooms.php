<?php

namespace App\Filament\Admin\Resources\RoomResource\Pages;

use App\Filament\Admin\Resources\RoomResource;
use App\Models\Room;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Collection;

class ListRooms extends ListRecords
{
    protected static string $resource = RoomResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }

    /**
     * Apply Insertion Sort to the records
     */
    public function getTableRecords(): Collection
    {
        // Get all rooms
        $rooms = Room::with(['roomType', 'images'])->get()->all();
        
        // Get sort column and direction (default to created_at desc)
        $sortColumn = $this->tableSortColumn ?? 'created_at';
        $sortDirection = $this->tableSortDirection ?? 'desc';
        
        // Apply Insertion Sort Algorithm
        $sortedRooms = Room::insertionSort($rooms, $sortColumn, $sortDirection);
        
        // Return as collection
        return new Collection($sortedRooms);
    }
}