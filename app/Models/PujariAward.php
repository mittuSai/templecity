<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PujariAward extends Model
{
    protected $table = 'pujari_awards';

    protected $guarded = [];

    protected $casts = [
        'certifications_awards' => 'array',
    ];
}
