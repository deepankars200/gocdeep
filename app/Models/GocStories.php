<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GocStories extends Model
{
    use HasFactory;
    protected $table="goc_stories";
    protected $primaryKey = 'stories_id';
    protected $guarded = [];
    public $timestamps = false;
    public function author(){
        return $this->hasOne(User::class, 'u_id', 'u_id');
    }
    public function userdetails(){
        return $this->hasOne(UserProfile::class, 'user_id','u_id');
    }
}
