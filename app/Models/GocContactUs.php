<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GocContactUs extends Model
{
    use HasFactory;
    protected $table = 'goc_contact_us';
    protected $primaryKey = "contact_id";
    protected $guarded = [];
    public $timestamps = false;
}
