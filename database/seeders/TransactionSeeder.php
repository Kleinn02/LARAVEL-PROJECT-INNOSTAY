<?php

namespace Database\Seeders;

use App\Models\Payment;
use App\Models\Transaction;
use Illuminate\Database\Seeder;

class TransactionSeeder extends Seeder
{
    public function run(): void
    {
        $payments = Payment::take(10)->get();

        foreach ($payments as $payment) {
            Transaction::create([
                'payment_id' => $payment->id,
                'amount' => $payment->amount,
                'status' => 'paid',
            ]);
        }
    }
}
