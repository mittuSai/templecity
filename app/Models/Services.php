<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Services extends Model
{
    protected $fillable = [
        'name',
        'image',
        'category_id',
        'description',
        'god_name',
        'is_active',
    ];

    public function category()
    {
        return $this->hasOne(DoctorCategories::class, 'id', 'category_id');
    }
}
