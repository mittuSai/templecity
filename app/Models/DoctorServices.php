<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DoctorServices extends Model
{
    use HasFactory;
    public $table = "doctor_services";

    protected $fillable = [
        'doctor_id',
        'service_id',
        'title',
    ];

    public function services()
    {
        return $this->hasMany(Services::class, 'id', 'service_id');
    }
    public function doctor()
    {
        return $this->hasOne(Doctors::class, 'id', 'doctor_id');
    }
}
