<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GocProductCustom extends Model
{
    use HasFactory;
    protected $table = 'goc_product_custom';
    protected $primaryKey = "custom_id";
    protected $guarded = [];
    public $timestamps = false;
}
