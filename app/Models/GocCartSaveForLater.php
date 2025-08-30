<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GocCartSaveForLater extends Model
{
    use HasFactory;
    protected $table = 'goc_cart_save_for_later';
    protected $primaryKey = "csfl_id";
    protected $guarded = [];
    public $timestamps = false;

    // Relation to GocProduct
    public function product()
    {
        return $this->belongsTo(GocProduct::class, 'item_id', 'product_id');
    }
    public function event(){
        return $this->belongsTo(GocEvents::class, 'item_id', 'event_id');
    }
}
