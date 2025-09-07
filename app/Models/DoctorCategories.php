<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use \App\Models\PujariService;

class DoctorCategories extends Model
{
    use HasFactory;
    public $table = "doctor_cats";

    public function pujariServices()
    {
        return $this->hasMany(PujariService::class, 'category_id');
    }
}
