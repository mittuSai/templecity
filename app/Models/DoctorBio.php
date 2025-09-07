<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DoctorBio extends Model
{
    use HasFactory;
    public $table = "pujari_bios";
    protected $hidden = ['id', 'pujari_id' ,'created_at', 'updated_at'];
    public function doctor()
    {
        return $this->hasOne(Doctors::class, 'id');
    }
}
