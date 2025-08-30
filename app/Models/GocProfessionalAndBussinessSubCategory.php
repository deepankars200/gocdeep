<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GocProfessionalAndBussinessSubCategory extends Model
{
    use HasFactory;
    protected $table = 'goc_professional_and_bussiness_subcategory';
    protected $primaryKey = 'pb_sub_cat_id';
    protected $guarded = [];
    public $timestamps = false;
}
