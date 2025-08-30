<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GocUserActivityLogs extends Model
{
    use HasFactory;
    protected $table = 'goc_user_activity_logs';
    protected $primaryKey = "user_activity_log_id";
    protected $guarded = [];
    public $timestamps = false;
}
