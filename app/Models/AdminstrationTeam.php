<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdminstrationTeam extends Model
{
    use HasFactory;
    protected $table = 'administration_teams';
    protected $fillable = [
        'temple_id',
        'image',
        'position',
        'name',
        'about',
    ];


    public function temple(){
        return $this->belongsTo(Temple::class);
    }
}


