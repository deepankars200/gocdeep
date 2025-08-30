<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ZConfigCity extends Model
{
    use HasFactory;
    protected $table = 'z_config_city';
    protected $primaryKey = "loc_id";
    protected $guarded = [];
    public $timestamps = false;
}
