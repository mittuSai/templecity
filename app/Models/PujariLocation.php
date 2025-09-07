<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PujariLocation extends Model
{
    use HasFactory;

 
    protected $table = 'pujari_locations';


    protected $guarded = [];


    public function pujari()
    {
        return $this->belongsTo(Doctor::class, 'pujari_id');
    }
}
