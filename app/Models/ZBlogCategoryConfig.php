<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ZBlogCategoryConfig extends Model
{
    use HasFactory;
    protected $table      = 'z_blogcategory_config';
    protected $primaryKey = "category_id";
    protected $guarded    = [];
    public $timestamps    = false;

    public function blogs()
    {
        return $this->hasMany(GocBlog::class, 'category_id', 'category_id');
    }
}
