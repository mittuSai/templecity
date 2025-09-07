<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DoctorBankAccount extends Model
{
    use HasFactory;
    public $table = "pujari_bank_details";
    protected $hidden = ['id', 'pujari_id' ,'created_at', 'updated_at'];
    public function doctor()
    {
        return $this->hasOne(Doctors::class, 'id');
    }
}
