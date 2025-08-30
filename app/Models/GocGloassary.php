<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GocGloassary extends Model
{
    use HasFactory;
    protected $table      = "goc_gloassary";
    protected $primaryKey = "gloassary_id";
    protected $guarded    = [];
    public $timestamps    = false;

    public function author(){
        return $this->hasOne(User::class, 'u_id','gloassary_author_id');
    }
}
