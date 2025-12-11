<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    // app/Models/Transaction.php

    protected $fillable = [
        'reference_number',
        'status',
        'transaction_date',
    ];

    public function payment()
    {
        return $this->belongsTo(Payment::class);
    }
}

