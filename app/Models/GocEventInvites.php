<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GocEventInvites extends Model
{
    use HasFactory;
    protected $table = 'goc_event_invites';
    protected $primaryKey = "event_invite_id"; // Change this to the actual primary key of the table.
    protected $guarded = [];
    public $timestamps = false;

    public function event()
    {
        return $this->belongsTo(GocEvents::class, 'event_id', 'event_id');
    }
}
