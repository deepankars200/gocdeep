<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GocInfographicsActivitylogs extends Model
{
    use HasFactory;
    protected $table = 'goc_infographics_activity_logs';
    protected $primaryKey = "infographics_activity_log_id";
    protected $guarded = [];
    public $timestamps = false;
}
