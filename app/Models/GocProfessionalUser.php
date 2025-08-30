<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GocProfessionalUser extends Model
{
    use HasFactory;
    // prof_id
    protected $table = 'goc_professional_user';
    protected $primaryKey = "prof_id";
    protected $guarded = [];
    public $timestamps = false;
}
