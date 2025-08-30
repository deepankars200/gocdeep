<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GocListActivityLogs extends Model
{
    use HasFactory;
    protected $table = 'goc_lists_activity_logs';
    protected $primaryKey = "lists_activity_log_id";
    protected $guarded = [];
    public $timestamps = false;
}
