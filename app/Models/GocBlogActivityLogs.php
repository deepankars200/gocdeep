<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GocBlogActivityLogs extends Model
{
    use HasFactory;
    protected $table = 'goc_blogs_activity_log';
    protected $primaryKey = "blog_activity_log_id";
    protected $guarded = [];
    public $timestamps = false;

    public function getBlog(){
        return $this->hasMany(GocBlog::class, 'blog_id','id');
    }
    public function profile(){
        return $this->hasOne(User::class, 'u_id','u_id');
    }
}
