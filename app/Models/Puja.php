<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Puja extends Model
{
    use HasFactory;
    protected $fillable = [
        'temple_id',
        'name',
        'type',
        'first_date',
        'last_date',
        'duration',
        'frequency',
        'amount',
        'about',
        'procedure',
        'slokam',
        'benefits',
        'image',
        'is_active',
    ];

   
    public function temple()
    {
        return $this->belongsTo(Temple::class);
    }
}
