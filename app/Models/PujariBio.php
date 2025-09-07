<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PujariBio extends Model
{
    protected $table = 'pujari_bios'; // Explicitly specify the table name

    protected $guarded = []; // Allow all fields except those listed (none in this case)
}
