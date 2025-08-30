<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GocReviewAndRatingGallery extends Model
{
    use HasFactory;
    protected $table = 'goc_review_rating_gallery';
    protected $primaryKey = "rimg_id";
    protected $guarded = [];
    public $timestamps = false;
    public function review()
    {
        return $this->belongsTo(GocReviewAndRatings::class, 'rimg_r_id', 'r_id');
    }
}
