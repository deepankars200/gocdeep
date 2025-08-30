<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GocLikeCategory extends Model
{
    use HasFactory;
    protected $table = 'goc_like_category';
    protected $primaryKey = "lc_id";
    protected $guarded = [];
    public $timestamps = false;
}
