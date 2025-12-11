<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        // In your migration file that creates the trigger
        DB::unprepared('
            CREATE TRIGGER after_booking_insert
            AFTER INSERT ON bookings
            FOR EACH ROW
            BEGIN
                DECLARE msg TEXT;
                
                SET msg = CONCAT(
                    "New booking ",
                    IFNULL(NEW.id, "unknown"),
                    " for room ",
                    IFNULL(NEW.room_id, "unknown"),
                    " by ",
                    IFNULL(NEW.guest_name, "unknown guest")
                );
                
                INSERT INTO booking_notifications 
                    (booking_id, message, created_at, updated_at)
                VALUES 
                    (NEW.id, msg, NOW(), NOW());
            END
        ');
    }

    public function down()
    {
        DB::unprepared('DROP TRIGGER IF EXISTS after_booking_insert');
    }
};