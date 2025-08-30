<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GocEventParticipants extends Model
{
    use HasFactory;
    protected $table = 'goc_events_participants';
    protected $primaryKey = "p_id"; // Change this to the actual primary key of the table.
    protected $guarded = [];
    public $timestamps = false;

    public function user()
    {
        return $this->belongsTo(User::class, 'p_user_id', 'u_id');
    }

    public function event()
    {
        return $this->belongsTo(GocEvents::class, 'p_event_id', 'event_id');
    }
    public function reviewrating(){
        return $this->belongsTo(GocEventReviewAndRating::class, 'p_event_id', 'event_id');
    }
}
