<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GocBlog extends Model
{
    use HasFactory;
    protected $table      = 'goc_blogs';
    protected $primaryKey = "blog_id";
    protected $guarded    = [];
    public $timestamps    = false;

    public function blogCategory()
    {
        return $this->hasMany(ZBlogCategoryConfig::class, 'category_id', 'category_id');
    }
    public function author()
    {
        return $this->hasOne(User::class, 'u_id', 'blog_author_id');
    }
    public function comment()
    {
        return $this->hasMany(GocBlogComment::class, 'blog_id', 'blog_id')->orderBy('cmt_id', 'DESC');
    }
    public function latestEndorsers()
    {
        return $this->hasMany(GocBlogActivityLogs::class, 'id')
            ->where('activity_type', 'Blog Endrosed')
            ->with('profile')
            ->latest('blog_activity_log_id')
            ->take(3);
    }
}
