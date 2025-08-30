<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ZConfigSize extends Model
{
    use HasFactory;
    protected $table = 'z_size_config';
    protected $primaryKey = "size_id";
    protected $guarded = [];
    public $timestamps = false;
}
