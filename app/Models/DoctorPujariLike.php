<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DoctorPujariLike extends Model
{
    use HasFactory;
    public $table = "pujari_likes";

    public function user()
    {
        return $this->hasOne(Users::class, 'id');
    }
}
