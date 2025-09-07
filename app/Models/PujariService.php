<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use \App\Models\DoctorCategories;

class PujariService extends Model
{
    use HasFactory;
    public $table = "services";


    public function doctorCategory()
    {
        return $this->belongsTo(DoctorCategories::class, 'category_id');
    }
}