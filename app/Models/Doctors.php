<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Doctors extends Model
{
    use HasFactory;
    public $table = "doctors";
    protected $guarded = [];

    public $casts = [
        'consultation_fee' => 'integer',
    ];




    public function category()
    {
        return $this->hasOne(DoctorCategories::class, 'id', 'category_id');
    }
    public function bankAccount()
    {
        return $this->hasOne(DoctorBankAccount::class, 'pujari_id', 'id');
    }
    public function reviews()
    {
        return $this->hasMany(DoctorReviews::class, 'doctor_id', 'id');
    }
    public function holidays()
    {
        return $this->hasMany(DoctorHolidays::class, 'doctor_id', 'id');
    }
    public function slots()
    {
        return $this->hasMany(DoctorAppointmentSlots::class, 'doctor_id', 'id');
    }
    public function awards()
    {
        return $this->hasMany(DoctorAwards::class, 'pujari_id', 'id');
    }

    public function services()
    {
        return $this->hasMany(DoctorServices::class, 'doctor_id', 'id')
            ->whereHas('services');
    }


    public function expertise()
    {
        return $this->hasMany(DoctorExpertise::class, 'doctor_id', 'id');
    }
    public function experience()
    {
        return $this->hasMany(DoctorExperience::class, 'pujari_id', 'id');
    }
    public function serviceLocations()
    {
        return $this->hasMany(DoctorServiceLocations::class, 'pujari_id', 'id');
    }

    public function communities()
    {
        return $this->hasMany(DoctorCommunities::class, 'pujari_id', 'id');
    }

    public function bio()
    {
        return $this->hasMany(DoctorBio::class, 'pujari_id', 'id');
    }

    public function gallery()
    {
        return $this->hasMany(DoctorGallery::class, 'pujari_id', 'id');
    }

    public function education()
    {
        return $this->hasMany(DoctorEducation::class, 'pujari_id', 'id');
    }

    public function language()
    {
        return $this->hasMany(DoctorLanguage::class, 'pujari_id', 'id');
    }

    public function likedUsers()
    {
        return $this->belongsToMany(Users::class, 'pujari_likes', 'pujari_id', 'user_id')
            ->select('users.id', 'fullname', 'profile_image');
    }



    public function avgRating()
    {
        return $this->reviews->avg('rating');
    }

    public function subscriptions()
    {
        return $this->hasMany(DoctorSubscription::class, 'doctor_id', 'id');
    }
}
