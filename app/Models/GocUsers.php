<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GocJoinCommunityUsers extends Model
{
    use HasFactory;
    protected $table = 'goc_join_community_user';
    protected $primaryKey = "user_id";
    protected $guarded = [];
    public $timestamps = false;
}
