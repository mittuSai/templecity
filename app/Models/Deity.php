<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Deity extends Model
{
    use HasFactory;

    protected $fillable = [
        'temple_id',
        'image',
        'deity_info',
        'deity_name',
        'about',
    ];

    // Relation: Deity belongs to Temple
    public function temple()
    {
        return $this->belongsTo(Temple::class);
    }
}
