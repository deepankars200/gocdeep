<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GocTempUser extends Model
{
    use HasFactory;
    protected $table = 'goc_temp_user';
    protected $primaryKey = "signup_id";
    protected $guarded = [];
    public $timestamps = false;
}
