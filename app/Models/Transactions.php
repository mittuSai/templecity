<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transactions extends Model
{
    protected $fillable = [
        'transaction_id',
        'transaction_summary',
        'amount',
        'user_id',
    ];
}
