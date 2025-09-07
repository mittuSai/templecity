<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TempleAmenities extends Model
{
    use HasFactory;

    protected $fillable=[
        'temple_id',
        'name'
    ];

    public function temple(){
        return $this->belongsTo(Temple::class);
    }
}
