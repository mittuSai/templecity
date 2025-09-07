<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DoctorSubscription extends Model
{
    protected $fillable = [
        'doctor_id',
        'subscription_id',
        'start_date',
        'end_date',
        'status',
        'price',
        'transaction_id',
    ];

    protected $with = [
        'doctor',
        'subscription',
        'transaction'
    ];


    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
    ];

    public function doctor(){
        return $this->belongsTo('App\Models\Doctors','doctor_id','id');
    }
    public function subscription(){
        return $this->belongsTo('App\Models\Subscription','subscription_id','id');
    }
    public function transaction(){
        return $this->belongsTo('App\Models\Transactions','transaction_id','id');
    }
}
