<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ZConfigPickupAddress extends Model
{
    use HasFactory;
    protected $table = 'zconfig_pickup_address';
    protected $primaryKey = "pickup_id";
    protected $guarded = [];
    public $timestamps = false;
}
