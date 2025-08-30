<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GocInfoGraphics extends Model
{
    use HasFactory;
    protected $table = 'goc_info_graphics';
    protected $primaryKey = "info_id";
    protected $guarded = [];
    public $timestamps = false;
}
