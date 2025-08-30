<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ZConfigSafety extends Model
{
    use HasFactory;
    protected $table = 'z_safety_config';
    protected $primaryKey = "safety_id";
    protected $guarded = [];
    public $timestamps = false;
}
