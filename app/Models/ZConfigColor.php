<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ZConfigColor extends Model
{
    use HasFactory;
    protected $table = 'z_color_config';
    protected $primaryKey = "color_id";
    protected $guarded = [];
    public $timestamps = false;
}
