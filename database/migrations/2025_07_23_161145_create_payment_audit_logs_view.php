<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        DB::statement("
            CREATE VIEW payment_audit_logs_view AS
            SELECT 
                pal.id,
                pal.payment_id,
                pal.user_id,
                u.name AS user_name,
                pal.amount,
                pal.payment_method,
                pal.status,
                pal.logged_at
            FROM payment_audit_logs pal
            JOIN users u ON pal.user_id = u.id
        ");
    }

    public function down(): void
    {
        DB::statement("DROP VIEW IF EXISTS payment_audit_logs_view");
    }
};
