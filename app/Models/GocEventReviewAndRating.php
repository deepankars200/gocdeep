<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class GocEventReviewAndRating extends Model
{
    use HasFactory;
    protected $table = 'goc_event_review_rating';
    protected $primaryKey = "er_id";
    protected $guarded = [];
    public $timestamps = false;
    public function event(){
        $today        = Carbon::now();
        return $this->belongsTo(GocEvents::class, 'event_id','event_id')->where('event_end_timing', '<', $today);
    }
    public function user(){
        return $this->belongsTo(User::class, 'u_id','u_id');
    }
}
