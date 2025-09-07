<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PujariCommunity extends Model
{
    protected $table = 'pujari_communities';

    protected $guarded = ['id'];

    public $timestamps = false; // Since you're storing dates as varchar
}
