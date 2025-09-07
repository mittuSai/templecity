<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PujariSpiritualQualification extends Model
{
    protected $table = 'pujari_spiritual_qualifications';

    protected $guarded = [];

    public function pujari()
    {
        return $this->belongsTo(Pujari::class);
    }
}