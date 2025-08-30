<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GocHelpful extends Model
{
    use HasFactory;
    protected $table='goc_helpful';
    protected $primaryKey = 'hf_id';
    protected $guarded = [];
    public $timestamps = false;
}

