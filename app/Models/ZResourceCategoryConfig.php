<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\GocResource;

class ZResourceCategoryConfig extends Model
{
    use HasFactory;
    protected $table = 'z_resourcecategory_config';
    protected $primaryKey = "res_category_id";
    protected $guarded = [];
    public $timestamps = false;


    /**
     * Define the relationship to resources.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function resources()
    {
        return $this->hasMany(GocResource::class, 'res_category_id', 'res_category_id');
    }
}
