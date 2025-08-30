<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GocProductActivityLogs extends Model
{
    use HasFactory;
    protected $table = 'goc_product_activity_log';
    protected $primaryKey = "product_activity_log_id ";
    protected $guarded = [];
    public $timestamps = false;
}
