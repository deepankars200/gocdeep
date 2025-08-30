<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\GocProduct;

class GocProductGallery extends Model
{
    use HasFactory;

    protected $table = 'goc_product_gallery';
    protected $primaryKey = 'gallery_id';
    protected $guarded = [];
    public $timestamps = false;

    // Define the relationship
    public function product()
    {
        return $this->belongsTo(GocProduct::class, 'product_id', 'product_id');
    }
}
