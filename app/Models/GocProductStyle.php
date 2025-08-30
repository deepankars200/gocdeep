<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GocProductStyle extends Model
{
    use HasFactory;
    protected $table = 'goc_product_style';
    protected $primaryKey = "style_id";
    protected $guarded = [];
    public $timestamps = false;
}
