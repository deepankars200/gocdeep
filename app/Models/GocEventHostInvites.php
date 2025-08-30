<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GocEventHostInvites extends Model
{
    use HasFactory;
    protected $table = 'goc_event_host_invites';
    protected $primaryKey = "h_id"; // Change this to the actual primary key of the table.
    protected $guarded = [];
    public $timestamps = false;


    public function invited_user()
    {
        return $this->belongsTo(User::class, 'h_invited_u_id', 'u_id');
    }
    public function invited_participant()
    {
        return $this->belongsTo(GocEventParticipants::class, 'h_invited_participant_id', 'p_id');
    }
    public function invited_by_user()
    {
        return $this->belongsTo(User::class, 'h_invite_by_u_id', 'u_id');
    }
    public function invited_by_participant()
    {
        return $this->belongsTo(GocEventParticipants::class, 'h_invite_by_participant_id', 'p_id');
    }
    public function event()
    {
        return $this->belongsTo(GocEvents::class, 'h_event_id', 'event_id');
    }
}
