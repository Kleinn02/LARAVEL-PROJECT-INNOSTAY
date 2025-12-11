<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Modify total_price to have default 0.00
        Schema::table('bookings', function (Blueprint $table) {
            $table->decimal('total_price', 10, 2)->default(0)->change();
        });

        // Add payment_status column if it doesn't exist
        if (!Schema::hasColumn('bookings', 'payment_status')) {
            Schema::table('bookings', function (Blueprint $table) {
                $table->string('payment_status', 20)->default('pending');
            });
        }
    }

    public function down()
    {
        // Optional: You can undo changes here
    }
};
