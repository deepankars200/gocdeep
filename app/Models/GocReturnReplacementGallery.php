<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GocReturnReplacementGallery extends Model
{
    use HasFactory;
    protected $table = 'goc_order_return_replacement_gallery';
    protected $primaryKey = 'rr_image_id';
    protected $guarded = [];
    public $timestamps = false;
}
