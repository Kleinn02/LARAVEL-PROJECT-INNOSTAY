<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        DB::statement("
            CREATE VIEW payment_views AS
            SELECT 
                payments.id,
                users.name AS user_name,
                payments.amount,
                payments.payment_method,
                payments.name AS payer_name,
                payments.card_number,
                payments.ewallet_id,
                payments.bank_name,
                payments.account_number,
                payments.created_at
            FROM payments
            JOIN users ON users.id = payments.user_id
        ");
    }

    public function down(): void
    {
        DB::statement("DROP VIEW IF EXISTS payment_views");
    }
};
