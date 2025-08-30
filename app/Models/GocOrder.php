<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class GocOrder extends Model
{
    use HasFactory;

    protected $table = 'goc_order';
    protected $primaryKey = "order_id";
    protected $guarded = [];
    public $timestamps = false;

    public function review()
    {
        return $this->hasOne(GocReviewAndRatings::class, 'prod_id', 'item_id')->where('u_id', Auth::user()->u_id);
    }
    // Relationship: Fetch product only if item_type is 'product'
    public function product()
    {
        return $this->belongsTo(GocProduct::class, 'item_id', 'product_id');
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'u_id', 'u_id');
    }

    public function event()
    {
        return $this->belongsTo(GocEvents::class, 'item_id', 'event_id');
    }
    public function history(){
        return $this->hasMany(GocOrderActivityLogs::class, 'order_id','order_id');
    }
}
