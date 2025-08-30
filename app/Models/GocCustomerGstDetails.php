<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GocCustomerGstDetails extends Model
{
    use HasFactory;
    protected $table = 'goc_customer_gst_details';
    protected $primaryKey = "gst_id";
    protected $guarded = [];
    public $timestamps = false;
}
