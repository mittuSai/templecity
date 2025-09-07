<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PujariLanguage extends Model
{
    protected $table = 'pujari_languages';

    protected $guarded = []; // You requested guarded, so all fields are mass assignable

    public $timestamps = false; // Because timestamps are VARCHAR, not managed by Laravel
}
