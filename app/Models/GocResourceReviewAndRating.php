<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GocResourceReviewAndRating extends Model
{
    use HasFactory;
    protected $table      = 'goc_resource_review_and_rating';
    protected $primaryKey = "r_id";
    protected $guarded    = [];
    public $timestamps    = false;
}
