<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GocProductVariant extends Model
{
    use HasFactory;
    protected $table = 'goc_product_variant';
    protected $primaryKey = "variant_id";
    protected $guarded = [];
    public $timestamps = false;
}
