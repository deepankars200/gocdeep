<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GocProductQuestion extends Model
{
    use HasFactory;
    protected $table = 'goc_product_question';
    protected $primaryKey = 'q_id';
    protected $guarded = [];
    public $timestamps = false;

    public function answer(){
        return $this->hasMany(GocProductQuestionAnswer::class, 'q_id','q_id')->orderBy('ans_id','DESC');
    }
    public function product(){
        return $this->belongsTo(GocProduct::class, 'prod_id','product_id');
    }
    public function asker(){
        return $this->hasOne(User::class, 'u_id','u_id');
    }
}
