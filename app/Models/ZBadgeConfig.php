<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ZBadgeConfig extends Model
{
    use HasFactory;
    protected $table = 'z_badge_config';
    protected $primaryKey = "badge_id";
    protected $guarded = [];
    public $timestamps = false;
}
