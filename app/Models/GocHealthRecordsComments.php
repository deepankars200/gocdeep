<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GocHealthRecordsComments extends Model
{
    use HasFactory;
    protected $table = 'goc_health_records_comments';
    protected $primaryKey = "hrcmt_id";
    protected $guarded = [];
    public $timestamps = false;

    
    public function user()
    {
        return $this->belongsTo(User::class, 'u_id', 'u_id');
    }
    // Self-referencing "parent comment"
    public function repliedTo()
    {
        return $this->belongsTo(GocHealthRecordsComments::class, 'hrcmt_replied_to_id', 'hrcmt_id');
    }

    // Optional: define reverse relationship — "replies"
    public function replies()
    {
        return $this->hasMany(GocHealthRecordsComments::class, 'hrcmt_replied_to_id', 'hrcmt_id');
    }

    public function mainParent()
    {
        return $this->belongsTo(GocHealthRecordsComments::class, 'hrcmt_parent_id', 'hrcmt_id');
    }

    public function allChilds()
    {
        return $this->hasMany(GocHealthRecordsComments::class, 'hrcmt_parent_id', 'hrcmt_id');
    }
}
