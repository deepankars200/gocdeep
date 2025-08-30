<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GocProductSpecification extends Model
{
    use HasFactory;
    protected $table = 'goc_product_specification';
    protected $primaryKey = "specification_id";
    protected $guarded = [];
    public $timestamps = false;
}
