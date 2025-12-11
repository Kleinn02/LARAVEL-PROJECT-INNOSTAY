<?php

namespace App\Helpers;

class InsertionSort
{
    /**
     * Sort rooms using Insertion Sort algorithm
     * 
     * @param array $rooms - Array of Room models
     * @param string $sortBy - 'name' or 'price'
     * @param string $order - 'asc' or 'desc'
     * @return array - Sorted array of rooms
     */
    public static function sortRooms($rooms, $sortBy = 'name', $order = 'asc')
    {
        $n = count($rooms);
        
        // Insertion Sort Algorithm
        for ($i = 1; $i < $n; $i++) {
            $key = $rooms[$i];
            $j = $i - 1;

            // Compare based on sortBy parameter
            while ($j >= 0 && self::compare($rooms[$j], $key, $sortBy, $order)) {
                $rooms[$j + 1] = $rooms[$j];
                $j = $j - 1;
            }
            $rooms[$j + 1] = $key;
        }

        return $rooms;
    }

    /**
     * Compare two rooms based on sort criteria
     */
    private static function compare($room1, $room2, $sortBy, $order)
    {
        if ($sortBy === 'name') {
            $value1 = strtolower($room1->name);
            $value2 = strtolower($room2->name);
            
            if ($order === 'asc') {
                return $value1 > $value2;
            } else {
                return $value1 < $value2;
            }
        } elseif ($sortBy === 'price') {
            $value1 = floatval($room1->price);
            $value2 = floatval($room2->price);
            
            if ($order === 'asc') {
                return $value1 > $value2;
            } else {
                return $value1 < $value2;
            }
        }
        
        return false;
    }
}