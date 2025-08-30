<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ZHsnSacConfig extends Model
{
    use HasFactory;
    protected $table = 'z_hsn_sac_config';
    protected $primaryKey = "hsn_sac_id";
    protected $guarded = [];
    public $timestamps = false;
}
