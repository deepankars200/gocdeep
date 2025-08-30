<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gocshort extends Model
{
    use HasFactory;
    protected $table = 'goc_shorts';
    protected $primaryKey = "shorts_id";
    protected $guarded = [];
    public $timestamps = false;
}
