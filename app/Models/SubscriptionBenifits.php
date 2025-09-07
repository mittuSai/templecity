<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubscriptionBenifits extends Model
{
    protected $fillable = [
        'subscription_id',
        'name',
        'is_active',
    ];
}
