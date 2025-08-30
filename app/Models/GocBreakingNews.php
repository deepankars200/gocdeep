<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GocBreakingNews extends Model
{
    use HasFactory;
    protected $table = 'goc_breaking_news';
    protected $primaryKey = "news_id";
    protected $guarded = [];
    public $timestamps = false;
}
