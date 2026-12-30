<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'merchant_id',
        'phone',
        'amount',
        'fee',
        'status',
        'idempontency_key'
    ];

    public function merchant(){
        return $this->belongsTo(Merchant::class);
    }
}
