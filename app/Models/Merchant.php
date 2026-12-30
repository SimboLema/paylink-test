<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Merchant extends Model
{
    protected $fillable = [
        'merchant_id',
        'name',
        'balance'
    ];

    public function payment(){
        return $this->hasMany(Payment::class);
    }
}
