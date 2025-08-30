<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\GocProduct;
use App\Models\User;

class GocWishList extends Model
{
    use HasFactory;

    protected $table = 'goc_wishlist';
    protected $primaryKey = "id";
    protected $guarded = [];
    public $timestamps = false;

    // Relation to GocProduct
    public function product()
    {
        return $this->belongsTo(GocProduct::class, 'product_id', 'product_id');
    }

    // Relation to User model
    public function user()
    {
        return $this->belongsTo(User::class, 'u_id', 'u_id'); // Assuming 'u_id' in GocWishList references 'id' in User
    }
}
