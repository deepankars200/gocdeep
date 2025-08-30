<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ZCategoryConfig extends Model
{
    use HasFactory;
    protected $table      = 'z_category_config';
    protected $primaryKey = "category_id";
    protected $guarded    = [];
    public $timestamps    = false;

    public function products()
    {
        return $this->hasMany(GocProduct::class, 'category_id', 'category_id');
    }
    public function getProductCountAttribute()
    {
        return GocProduct::whereRaw('FIND_IN_SET(?, category_id)', [$this->category_id])->count();
    }
}
