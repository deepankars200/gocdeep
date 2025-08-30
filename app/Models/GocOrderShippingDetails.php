<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GocOrderShippingDetails extends Model
{
    use HasFactory;
    protected $table = 'goc_order_shipping_details';
    protected $primaryKey = "shipping_order_id";
    protected $guarded = [];
    public $timestamps = false;
}
