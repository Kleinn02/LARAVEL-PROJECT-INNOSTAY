<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('bookings', function (Blueprint $table) {
            // Primary Key
            $table->id();

            // Foreign Keys
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('room_id')->nullable()->constrained()->nullOnDelete();

            // Booking Details
            $table->string('guest_name')->FULLTEXT();
            $table->date('check_in_date');
            $table->date('check_out_date');
            
            // Pricing
            $table->decimal('total_price', 10, 2);
            $table->decimal('amount_paid', 10, 2)->default(0);
            
            // Status & Payment
            $table->string('status')->default('pending');
            $table->string('payment_status')->default('pending');
            $table->text('special_requests')->nullable();

            // Timestamps
            $table->timestamps();
            $table->softDeletes();

            // Indexes (previously in the separate migration)
            $table->index(['check_in_date', 'check_out_date']);
            $table->index(['status', 'payment_status']);
            $table->index(['room_id', 'user_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('bookings');
    }
};