<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GocCoupon extends Model
{
    use HasFactory;
    protected $table = 'goc_coupon';
    protected $primaryKey = "coupon_id";
    protected $guarded = [];
    public $timestamps = false;
}
