<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ZInterventionConfig extends Model
{
    use HasFactory;
    protected $table = 'z_intervention_config';
    protected $primaryKey = "intervention_id";
    protected $guarded = [];
    public $timestamps = false;

    public function getProductCount()
    {
        return GocProduct::whereRaw('FIND_IN_SET(?, goc_product.intervention_id)', [$this->intervention_id])
            ->count();
    }
}
