<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GocSavedCard extends Model
{
    use HasFactory;
    protected $table = 'goc_saved_card';
    protected $primaryKey = "card_id";
    protected $guarded = [];
    public $timestamps = false;
}
