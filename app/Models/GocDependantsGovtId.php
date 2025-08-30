<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GocDependantsGovtId extends Model
{
    use HasFactory;
    protected $table = 'goc_dependants_gov_id';
    protected $primaryKey = "dgi_id";
    protected $guarded = [];
    public $timestamps = false;
}
