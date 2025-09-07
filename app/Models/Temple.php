<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Temple extends Model
{
    use HasFactory;

    protected $fillable = [
        'tagline',
        'temple_name',
        'location',
        'landmark',
        'history_significance',
        'rituals',
        'opening_time',
        'closing_time',
        'trust_info',
        'facilities_guidelines',
        'how_to_reach',
        'status',
    ];
   
    public function images()
    {
        return $this->hasMany(TempleImage::class);
    }
    public function donations()
    {
        return $this->hasMany(Donation::class);
    }
    public function puja()
    {
        return $this->hasMany(Puja::class);
    }
    public function services(){
        return $this->hasMany(TempleService::class);
    }
    public function amenities()
    {
        return $this->hasMany(TempleAmenities::class);
    }
    public function deity()
    {
        return $this->hasMany(Deity::class);
    }
    public function team()
    {
        return $this->hasMany(AdminstrationTeam::class);
    }
}
