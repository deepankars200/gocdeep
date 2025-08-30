<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GocSavedUPI extends Model
{
    use HasFactory;
    protected $table = 'goc_saved_upi';
    protected $primaryKey = "upi_id";
    protected $guarded = [];
    public $timestamps = false;
}
