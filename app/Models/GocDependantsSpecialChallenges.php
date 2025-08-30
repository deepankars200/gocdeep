<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GocDependantsSpecialChallenges extends Model
{
    use HasFactory;
    protected $table = 'goc_dependants_special_challenges';
    protected $primaryKey = "dsc_id";
    protected $guarded = [];
    public $timestamps = false;
}
