<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ZInterestConfig extends Model
{
    use HasFactory;
    protected $table = 'z_interest_config';
    protected $primaryKey = "interest_id";
    protected $guarded = [];
    public $timestamps = false;
}
