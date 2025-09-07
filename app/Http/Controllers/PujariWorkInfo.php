<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PujariWorkExperience extends Model
{
    protected $table = 'pujari_work_experiences';

    protected $guarded = []; // Use guarded as per your request

    // If you want to define relationship with Pujari
    public function pujari()
    {
        return $this->belongsTo(Pujari::class, 'pujari_id');
    }
}
