<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GocNotification extends Model
{
    use HasFactory;
    protected $table = 'goc_notification';
    protected $primaryKey = "notf_id";
    protected $guarded = [];
    public $timestamps = false;
}
