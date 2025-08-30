<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GocShortsActivityLogs extends Model
{
    use HasFactory;
    protected $table = 'goc_shorts_activity_logs';
    protected $primaryKey = "shorts_activity_log_id";
    protected $guarded = [];
    public $timestamps = false;
}
