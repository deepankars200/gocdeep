<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GocMedicationComments extends Model
{
    use HasFactory;
    protected $table = 'goc_medications_comments';
    protected $primaryKey = "mdcmt_id";
    protected $guarded = [];
    public $timestamps = false;

    
    public function user()
    {
        return $this->belongsTo(User::class, 'u_id', 'u_id');
    }
    // Self-referencing "parent comment"
    public function repliedTo()
    {
        return $this->belongsTo(GocMedicationComments::class, 'mdcmt_replied_to_id', 'mdcmt_id');
    }

    // Optional: define reverse relationship — "replies"
    public function replies()
    {
        return $this->hasMany(GocMedicationComments::class, 'mdcmt_replied_to_id', 'mdcmt_id');
    }

    public function mainParent()
    {
        return $this->belongsTo(GocMedicationComments::class, 'mdcmt_parent_id', 'mdcmt_id');
    }

    public function allChilds()
    {
        return $this->hasMany(GocMedicationComments::class, 'mdcmt_parent_id', 'mdcmt_id');
    }
}
