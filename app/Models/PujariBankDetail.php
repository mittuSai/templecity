<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PujariBankDetail extends Model
{
    protected $table = 'pujari_bank_details';

    protected $guarded = [];

    public function pujari()
    {
        return $this->belongsTo(Pujari::class, 'pujari_id');
    }
}
