<?php

namespace App\Filament\Admin\Resources\BookingResource\Pages;

use App\Filament\Admin\Resources\BookingResource;
use App\Models\Booking;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Collection;

class ListBookings extends ListRecords
{
    protected static string $resource = BookingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Actions\CreateAction::make(),
        ];
    }

    /**
     * Apply Binary Search when user searches
     */
    public function getTableRecords(): Collection
    {
        // Get search query from the search bar
        $searchQuery = $this->tableSearch;
        
        // Get all bookings
        $allBookings = Booking::with(['user', 'room', 'notifications'])->get()->all();
        
        // If there's a search query, use Binary Search
        if (!empty($searchQuery)) {
            $searchResults = Booking::binarySearch($allBookings, $searchQuery);
            return new Collection($searchResults);
        }
        
        // If no search, return all bookings sorted by created_at (newest first)
        usort($allBookings, function($a, $b) {
            return strtotime($b->created_at) <=> strtotime($a->created_at);
        });
        
        return new Collection($allBookings);
    }
}