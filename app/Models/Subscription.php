<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Subscription extends Model
{
    protected $fillable = [
        'name',
        'price',
        'days',
        'is_active',
    ];

    protected $table = 'subscriptions';

    // protected $casts = [
    //     'start_date' => 'datetime',
    //     'end_date' => 'datetime',
    // ];

    public function subscriptionBenifits(): HasMany
    {
        return $this->hasMany(SubscriptionBenifits::class, 'subscription_id','id');
    }
}
