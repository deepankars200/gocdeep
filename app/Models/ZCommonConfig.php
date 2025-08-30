<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ZCommonConfig extends Model
{
    use HasFactory;
    protected $table = 'z_common_config';
    protected $primaryKey = "cc_id";
    protected $guarded = [];
    public $timestamps = false;
}
