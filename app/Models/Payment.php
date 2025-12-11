<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'booking_id', // ✅ Add this line!
        'user_id',
        'amount',
        'payment_method',
        'name',
        'card_number',
        'cvv',
        'ewallet_id',
        'bank_name',
        'account_number',
        'status',
    ];

    // app/Models/Payment.php

    protected static function booted()
    {
        static::created(function ($payment) {
            $payment->transaction()->create([
                'reference_number' => strtoupper(uniqid('TXN')),
                'status' => 'success', // or pending, if you want
                'transaction_date' => now(),
            ]);
        });
    }

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function transaction()
    {
        return $this->hasOne(Transaction::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

}
