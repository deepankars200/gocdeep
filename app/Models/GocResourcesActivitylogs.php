<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GocResourcesActivitylogs extends Model
{
    use HasFactory;
    protected $table = 'goc_resources_activity_logs';
    protected $primaryKey = "resources_activity_log_id";
    protected $guarded = [];
    public $timestamps = false;
}
