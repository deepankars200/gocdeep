<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GocProductQuestionAnswer extends Model
{
    use HasFactory;
    protected $table = 'goc_product_question_answer';
    protected $primaryKey = 'ans_id';
    protected $guarded=[];
    public $timestamps = false;
    public function question(){
        return $this->belongsTo(GocProductQuestion::class, 'q_id','q_id')->orderBy('ans_id','DESC');
    }
    public function author(){
        return $this->belongsTo(User::class, 'u_id','u_id');
    }
}
