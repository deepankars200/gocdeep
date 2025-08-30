<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GocReviewAndRatings extends Model
{
    use HasFactory;
    protected $table = 'goc_review_rating';
    protected $primaryKey = "r_id";
    protected $guarded = [];
    public $timestamps = false;
    public function rgalleries()
    {
        return $this->hasMany(GocReviewAndRatingGallery::class, 'rimg_r_id', 'r_id');
    }

}
