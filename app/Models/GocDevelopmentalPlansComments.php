<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GocDevelopmentalPlansComments extends Model
{
    use HasFactory;
    protected $table = 'goc_developmental_plans_comments';
    protected $primaryKey = "dpcmt_id";
    protected $guarded = [];
    public $timestamps = false;

    
    public function user()
    {
        return $this->belongsTo(User::class, 'u_id', 'u_id');
    }
    // Self-referencing "parent comment"
    public function repliedTo()
    {
        return $this->belongsTo(GocDevelopmentalPlansComments::class, 'dpcmt_replied_to_id', 'dpcmt_id');
    }

    // Optional: define reverse relationship — "replies"
    public function replies()
    {
        return $this->hasMany(GocDevelopmentalPlansComments::class, 'dpcmt_replied_to_id', 'dpcmt_id');
    }

    public function mainParent()
    {
        return $this->belongsTo(GocDevelopmentalPlansComments::class, 'dpcmt_parent_id', 'dpcmt_id');
    }

    public function allChilds()
    {
        return $this->hasMany(GocDevelopmentalPlansComments::class, 'dpcmt_parent_id', 'dpcmt_id');
    }
}
