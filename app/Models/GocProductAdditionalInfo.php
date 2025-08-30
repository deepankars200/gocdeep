<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GocProductAdditionalInfo extends Model
{
    use HasFactory;
    protected $table = 'goc_product_additional_information';
    protected $primaryKey = "addi_info_id";
    protected $guarded = [];
    public $timestamps = false;
}
