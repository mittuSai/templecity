<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TempleService extends Model
{
    use HasFactory;

    protected $fillable=[
        'name',
        'temple_id',
        'date',
        'price',
        'image',
    ];


    public function temple(){
        return $this->belongsTo(Temple::class);
    }
}
