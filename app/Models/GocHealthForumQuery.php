<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\GocHealthForumAnswer;
use App\Models\User;

class GocHealthForumQuery extends Model
{
    use HasFactory;

    protected $table = 'goc_healthforum_query';
    protected $primaryKey = "qry_id";
    protected $guarded = [];
    public $timestamps = false;

    /**
     * Relationship with GocJoinCommunityUsers
     * This assumes 'u_id' in GocHealthForumQuery references 'user_id' in GocJoinCommunityUsers
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'u_id', 'u_id');
    }
    public function userDetails()
    {
        return $this->belongsTo(UserProfile::class, 'u_id','user_id');
    }

    /**
     * Relationship with GocHealthForumAnswer
     * A query can have many answers.
     */
    public function answers()
    {
        return $this->hasMany(GocHealthForumAnswer::class, 'qry_id', 'qry_id');
    }
    public function answersCount()
    {
        return $this->answers()->count();
    }
}
