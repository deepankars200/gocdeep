<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GocBlogComment extends Model
{
    use HasFactory;
    protected $table = 'goc_blog_comment';
    protected $primaryKey = "cmt_id";
    protected $guarded = [];
    public $timestamps = false;
    public function blog(){
        return $this->hasOne(GocBlog::class, 'blog_id','blog_id');
    }
}
