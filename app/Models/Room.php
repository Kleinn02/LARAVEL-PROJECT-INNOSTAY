<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Room extends Model
{
    use LogsActivity;

    protected $fillable = [
        'room_number',
        'name',
        'type',
        'price',
        'description',
        'image',
        'status',
        'room_type_id',
    ];

    // Relationship: Room has many bookings
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['name', 'type', 'price', 'description', 'image'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->setDescriptionForEvent(fn(string $eventName) => "Room has been {$eventName}");
    }
    
    public function roomType()
    {
        return $this->belongsTo(RoomType::class, 'room_type_id');
    }

    public function images()
    {
        return $this->hasMany(RoomImage::class);
    }

    public function firstImage()
    {
        return $this->hasOne(RoomImage::class)->latestOfMany();
    }
    
    public function roomImages()
    {
        return $this->hasMany(RoomImage::class);
    }

    /**
     * INSERTION SORT ALGORITHM
     * Sorts rooms by name, price, or created_at using insertion sort
     * 
     * @param array $rooms - Array of Room objects
     * @param string $sortBy - 'name', 'price', or 'created_at'
     * @param string $order - 'asc' or 'desc'
     * @return array - Sorted array of rooms
     */
    public static function insertionSort($rooms, $sortBy = 'created_at', $order = 'desc')
    {
        $n = count($rooms);
        
        // Insertion Sort Algorithm Implementation
        for ($i = 1; $i < $n; $i++) {
            $key = $rooms[$i];  // Current room to insert
            $j = $i - 1;

            // Move elements greater than key one position ahead
            while ($j >= 0 && self::shouldSwap($rooms[$j], $key, $sortBy, $order)) {
                $rooms[$j + 1] = $rooms[$j];
                $j = $j - 1;
            }
            
            // Insert the key at correct position
            $rooms[$j + 1] = $key;
        }

        return $rooms;
    }

    /**
     * Compare two rooms based on sort criteria
     */
    private static function shouldSwap($room1, $room2, $sortBy, $order)
    {
        if ($sortBy === 'name') {
            // Compare room names (case-insensitive)
            $compare = strcasecmp($room1->name, $room2->name);
        } elseif ($sortBy === 'price') {
            // Compare room prices
            $compare = $room1->price <=> $room2->price;
        } elseif ($sortBy === 'created_at') {
            // Compare creation dates
            $compare = strtotime($room1->created_at) <=> strtotime($room2->created_at);
        } else {
            $compare = 0;
        }

        // Return true if rooms should be swapped
        return $order === 'asc' ? $compare > 0 : $compare < 0;
    }
}