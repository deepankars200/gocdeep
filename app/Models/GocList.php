<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GocList extends Model
{
    use HasFactory;
    protected $table = 'goc_lists';
    protected $primaryKey = "list_id";
    protected $guarded = [];
    public $timestamps = false;

    public function images(){
        return $this->hasMany(GocListsGallery::class, 'list_id','list_id');
    }
}
