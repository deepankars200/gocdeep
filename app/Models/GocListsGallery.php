<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GocListsGallery extends Model
{
    use HasFactory;
    protected $table = 'goc_lists_gallery';
    protected $primaryKey = "gallery_id";
    protected $guarded = [];
    public $timestamps = false;
    
    public function list(){
        return $this->belongsTo(GocList::class,'list_id','list_id');
    }
}
