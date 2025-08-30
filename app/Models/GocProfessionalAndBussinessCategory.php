<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GocProfessionalAndBussinessCategory extends Model
{
    use HasFactory;
    protected $table      = 'goc_professional_and_bussiness_category';
    protected $primaryKey = 'pb_cat_id';
    protected $guarded    = [];
    public $timestamps    = false;
}
