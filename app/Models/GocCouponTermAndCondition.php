<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GocCouponTermAndCondition extends Model
{
    use HasFactory;
    protected $table = 'goc_coupon_tc';
    protected $primaryKey = "tc_id";
    protected $guarded = [];
    public $timestamps = false;
}
