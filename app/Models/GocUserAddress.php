<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GocUserAddress extends Model
{
    use HasFactory;
    protected $table = 'goc_user_address';
    protected $primaryKey = "add_id";
    protected $guarded = [];
    public $timestamps = false;
}
