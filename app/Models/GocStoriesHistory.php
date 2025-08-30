<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GocStoriesHistory extends Model
{
    use HasFactory;
    protected $table="goc_stories_histories";
    protected $primaryKey = 'story_history_id';
    protected $guarded = [];
    public $timestamps = false;
}
