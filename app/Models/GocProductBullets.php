<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GocProductBullets extends Model
{
    use HasFactory;
    protected $table = 'goc_product_bullets';
    protected $primaryKey = "bullet_id";
    protected $guarded = [];
    public $timestamps = false;
}
