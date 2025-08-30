<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GocUserPanDetails extends Model
{
    use HasFactory;
    protected $table = 'goc_user_pandetails';
    protected $primaryKey = "pan_id";
    protected $guarded = [];
    public $timestamps = false;
}
