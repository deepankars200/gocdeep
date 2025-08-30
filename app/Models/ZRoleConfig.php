<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ZRoleConfig extends Model
{
    use HasFactory;
    protected $table = 'z_role_config';
    protected $primaryKey = "role_id";
    protected $guarded = [];
    public $timestamps = false;
}
