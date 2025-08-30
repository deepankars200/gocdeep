<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GocDependantAllergyDetails extends Model
{
    use HasFactory;
    protected $table = 'goc_dependants_allergy_details';
    protected $primaryKey = "dad_id";
    protected $guarded = [];
    public $timestamps = false;
}
