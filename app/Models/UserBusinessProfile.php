<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserBusinessProfile extends Model
{
    use HasFactory;
    protected $table = 'user_business_profile';
    protected $primaryKey = "bus_id";
    protected $guarded = [];
    public $timestamps = false;
}
