<?php
namespace App\Models;

use App\Models\ZResourceCategoryConfig;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GocResource extends Model
{
    use HasFactory;
    protected $table      = 'goc_resource';
    protected $primaryKey = "res_id";
    protected $guarded    = [];
    public $timestamps    = false;

    /**
     * Define the relationship to the category.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function category()
    {
        return $this->belongsTo(ZResourceCategoryConfig::class, 'res_category_id', 'res_category_id');
    }
    public function categories()
    {
        $ids = array_filter(explode(',', $this->res_category_id));
        return ZResourceCategoryConfig::whereIn('res_category_id', $ids)->get();
    }
    public function getAuthorName(){
        return $this->hasOne(User::class, 'u_id','res_contributor')->with('userdetails');
    }
}
