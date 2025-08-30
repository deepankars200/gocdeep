<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GocLikeActivity extends Model
{
    use HasFactory;
    protected $table = 'goc_like_activity';
    protected $primaryKey = "l_id";
    protected $guarded = [];
    public $timestamps = false;

    public function user(){
        return $this->hasOne(User::class, 'u_id','u_id');
    }
}
