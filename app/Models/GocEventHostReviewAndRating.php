<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GocEventHostReviewAndRating extends Model
{
    use HasFactory;
    protected $table = 'goc_event_host_review_rating';
    protected $primaryKey = "er_id";
    protected $guarded = [];
    public $timestamps = false;
}
