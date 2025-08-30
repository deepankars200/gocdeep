<?php
namespace App\Models;

use App\Models\GocCart;
use App\Models\GocCartSaveForLater;
use App\Models\GocProductGallery;
use App\Models\GocProductQuestion;
use App\Models\GocWishList;
use App\Models\ZBrandConfig;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GocProduct extends Model
{
    use HasFactory;

    protected $table      = 'goc_product';
    protected $primaryKey = 'product_id';
    protected $guarded    = [];
    public $timestamps    = false;

    public function galleries()
    {
        return $this->hasMany(GocProductGallery::class, 'product_id', 'product_id');
    }

    // Relation to wishlist filtered by the authenticated user
    public function wishlist()
    {
        return $this->hasMany(GocWishlist::class, 'product_id', 'product_id')
            ->where('u_id', auth()->check() ? auth()->user()->u_id : null); // Check if user is authenticated
    }
    public function cart()
    {
        return $this->hasMany(GocCart::class, 'item_id', 'product_id')
            ->where('user_id', auth()->check() ? auth()->user()->u_id : null);
    }
    public function cart_save_for_later()
    {
        return $this->hasMany(GocCartSaveForLater::class, 'item_id', 'product_id')
            ->where('user_id', auth()->check() ? auth()->user()->u_id : null);
    }
    public function brand()
    {
        return $this->belongsTo(ZBrandConfig::class, 'brand_id', 'brand_id');
    }
    // public function question(){
    //     return $this->hasMany(GocProductQuestion::class, 'prod_id', 'product_id')
    //     ->where('u_id', auth()->check() ? auth()->user()->u_id : null)->orderBy('q_id','DESC');
    // }
    public function question()
    {
        return $this->hasMany(GocProductQuestion::class, 'prod_id', 'product_id')
            ->orderBy('q_id', 'DESC');
    }
}
