<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserLoginHistory extends Model
{
    use HasFactory;
    protected $table = 'user_login_history';
    protected $primaryKey = "login_history_id";
    protected $guarded = [];
    public $timestamps = false;
}
