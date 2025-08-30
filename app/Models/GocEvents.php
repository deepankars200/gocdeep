<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class GocEvents extends Model
{
    use HasFactory;
    protected $table = 'goc_events';
    protected $primaryKey = "event_id";
    protected $guarded = [];
    public $timestamps = false;

    public function user()
    {
        return $this->belongsTo(User::class, 'created_by', 'u_id');
    }
    public function host()
    {
        return $this->belongsTo(User::class, 'host', 'u_id');
    }
    public function participants()
    {
        return $this->hasMany(GocEventParticipants::class, 'p_event_id', 'event_id');
    }
    public function reviewrating()
    {
        return $this->hasMany(GocEventReviewAndRating::class, 'event_id', 'event_id')->where('u_id', Auth::user()->u_id);
    }
    public function hostReviewRating()
    {
        return $this->hasMany(GocEventHostReviewAndRating::class, 'event_id', 'event_id')->where('u_id', Auth::user()->u_id);
    }
}
