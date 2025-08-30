<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\GocHealthForumQuery;

class GocHealthForumAnswer extends Model
{
    use HasFactory;

    protected $table = 'goc_healthforumquery_answer';
    protected $primaryKey = "ans_id";
    protected $guarded = [];
    public $timestamps = false;

    /**
     * Relationship with users
     * This assumes 'u_id' in GocHealthForumAnswer references 'user_id' in users
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'u_id', 'u_id');
    }

    /**
     * Relationship with GocHealthForumQuery
     * This assumes 'qry_id' in GocHealthForumAnswer references 'qry_id' in GocHealthForumQuery
     */
    public function relatedQuery()
    {
        return $this->belongsTo(GocHealthForumQuery::class, 'qry_id', 'qry_id');
    }
}
