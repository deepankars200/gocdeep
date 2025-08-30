<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GocDevelopmentalPlans extends Model
{
    use HasFactory;
    protected $table = 'goc_developmental_plans';
    protected $primaryKey = "dp_id";
    protected $guarded = [];
    public $timestamps = false;


    public function userPlan()
    {
        return $this->belongsTo(User::class, 'dp_for', 'u_id');
    }

    public function dependantPlan()
    {
        return $this->belongsTo(GocDependants::class, 'dp_for', 'dependant_id');
    }
    public function uploadedUser()
    {
        return $this->belongsTo(User::class, 'u_id', 'u_id');
    }

    public function collaboraters()
    {
        return $this->hasMany(GocDevelopmentalPlanCollaborater::class, 'dpc_dp_id', 'dp_id');
    }
    public function acceptedCollaboraters()
    {
        return $this->hasMany(GocDevelopmentalPlanCollaborater::class, 'dpc_dp_id', 'dp_id')
            ->where('dpc_is_accepted', true);
    }
}
