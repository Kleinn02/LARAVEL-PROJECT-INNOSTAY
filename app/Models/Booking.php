<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Booking extends Model
{
    use LogsActivity;

    protected $fillable = [
        'user_id',
        'guest_name',
        'room_id',
        'check_in_date',
        'check_out_date',
        'status',
        'amount',
        'payment_status',
        'total_price',
        'booking_id',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function room() 
    {
        return $this->belongsTo(Room::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    protected static $logName = 'booking';
    protected static $logAttributes = [
        'user_id',
        'room_id',
        'status',
        'payment_status',
    ];
    protected static $logOnlyDirty = true;
    protected static $submitEmptyLogs = false;

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(static::$logAttributes)
            ->useLogName(static::$logName);
    }
    
    public function notifications()
    {
        return $this->hasMany(BookingNotification::class);
    }
    
    public function roomImages()
    {
        return $this->hasMany(RoomImage::class);
    }

    /**
     * BINARY SEARCH ALGORITHM
     * Search for a booking by guest name in a sorted array
     * 
     * @param array $bookings - Sorted array of Booking objects
     * @param string $searchTerm - Guest name to search for
     * @return array - Array of matching bookings
     */
    public static function binarySearch($bookings, $searchTerm)
    {
        $searchTerm = strtolower(trim($searchTerm));
        $results = [];
        
        // First, sort bookings by guest_name for binary search to work
        usort($bookings, function($a, $b) {
            return strcasecmp($a->guest_name, $b->guest_name);
        });
        
        $left = 0;
        $right = count($bookings) - 1;
        
        // Binary search to find first match
        while ($left <= $right) {
            $mid = floor(($left + $right) / 2);
            $midName = strtolower($bookings[$mid]->guest_name);
            
            // Check if search term is contained in the name (partial match)
            if (strpos($midName, $searchTerm) !== false) {
                // Found a match, now find all matches around it
                $results[] = $bookings[$mid];
                
                // Search left for more matches
                $i = $mid - 1;
                while ($i >= 0 && strpos(strtolower($bookings[$i]->guest_name), $searchTerm) !== false) {
                    array_unshift($results, $bookings[$i]);
                    $i--;
                }
                
                // Search right for more matches
                $i = $mid + 1;
                while ($i < count($bookings) && strpos(strtolower($bookings[$i]->guest_name), $searchTerm) !== false) {
                    $results[] = $bookings[$i];
                    $i++;
                }
                
                break;
            }
            
            // Continue binary search
            if ($searchTerm < $midName) {
                $right = $mid - 1;
            } else {
                $left = $mid + 1;
            }
        }
        
        return $results;
    }

    /**
     * LINEAR SEARCH ALGORITHM (Fallback for unsorted data)
     * Search for bookings by guest name
     * 
     * @param array $bookings - Array of Booking objects
     * @param string $searchTerm - Guest name to search for
     * @return array - Array of matching bookings
     */
    public static function linearSearch($bookings, $searchTerm)
    {
        $searchTerm = strtolower(trim($searchTerm));
        $results = [];
        
        // Linear Search Algorithm Implementation
        foreach ($bookings as $booking) {
            if (strpos(strtolower($booking->guest_name), $searchTerm) !== false) {
                $results[] = $booking;
            }
        }
        
        return $results;
    }
}