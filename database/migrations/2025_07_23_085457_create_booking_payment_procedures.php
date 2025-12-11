<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    // First drop procedures if they exist
    DB::unprepared('DROP PROCEDURE IF EXISTS CreateBookingOnly');
    DB::unprepared('DROP PROCEDURE IF EXISTS CreatePaymentOnly');

    // Then create procedures separately
    DB::unprepared(<<<SQL
    CREATE PROCEDURE CreateBookingOnly(
        IN p_user_id INT,
        IN p_guest_name VARCHAR(255),
        IN p_room_id INT,
        IN p_amount DECIMAL(10,2),
        IN p_check_in_date DATE,
        IN p_check_out_date DATE
    )
    BEGIN
        DECLARE v_booking_id INT;
        DECLARE v_room_booked INT DEFAULT 0;

        SELECT COUNT(*) INTO v_room_booked
        FROM rooms
        WHERE id = p_room_id AND (status = 'booked' OR availability_status = 'booked');

        IF v_room_booked > 0 THEN
            SELECT -1 AS booking_id;
        ELSE
            START TRANSACTION;

            INSERT INTO bookings (
                user_id, guest_name, room_id, check_in_date, check_out_date,
                status, amount, total_price, payment_status, created_at, updated_at
            )
            VALUES (
                p_user_id, p_guest_name, p_room_id, p_check_in_date, p_check_out_date,
                'booked', p_amount, p_amount, 'unpaid', NOW(), NOW()
            );

            SET v_booking_id = LAST_INSERT_ID();

            UPDATE rooms
            SET status = 'booked', availability_status = 'booked'
            WHERE id = p_room_id;

            COMMIT;

            SELECT v_booking_id AS booking_id;
        END IF;
    END;
    SQL);

    DB::unprepared(<<<SQL
    CREATE PROCEDURE CreatePaymentOnly(
        IN p_booking_id INT,
        IN p_user_id INT,
        IN p_amount DECIMAL(10,2),
        IN p_payment_method VARCHAR(20),
        IN p_cvv VARCHAR(10),
        IN p_ewallet_id VARCHAR(50),
        IN p_account_number VARCHAR(50)
    )
    BEGIN
        START TRANSACTION;

        INSERT INTO payments (
            booking_id, user_id, amount, payment_method,
            cvv, ewallet_id, account_number, status,
            created_at, updated_at
        )
        VALUES (
            p_booking_id, p_user_id, p_amount, p_payment_method,
            p_cvv, p_ewallet_id, p_account_number, 'paid',
            NOW(), NOW()
        );

        UPDATE bookings
        SET payment_status = 'paid'
        WHERE id = p_booking_id;

        COMMIT;
    END;
    SQL);
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('booking_payment_procedures');
    }
};
