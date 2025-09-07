<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubscriptionUser extends Model
{
    protected $guarded = [];

  
    public function subscription()
    {
        return $this->belongsTo(Subscription::class);
    }

    
       public function user()
    {
        return $this->hasMany(Doctors::class, 'user_id', 'id');
    }
}
