<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DoctorServiceLocations extends Model
{
    use HasFactory;
    public $table = "pujari_locations";
    protected $hidden = ['id', 'pujari_id' ,'created_at', 'updated_at'];
    public function doctor()
    {
        return $this->hasOne(Doctors::class, 'id');
    }
}
