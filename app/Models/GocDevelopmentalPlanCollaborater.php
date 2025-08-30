<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GocDevelopmentalPlanCollaborater extends Model
{
    use HasFactory;

    protected $table = 'goc_developmental_plan_collaborater';
    protected $primaryKey = "dpc_id";
    protected $guarded = [];
    public $timestamps = false;

    public function developmentalPlan(){
        return $this->belongsTo(GocDevelopmentalPlans::class, 'dpc_dp_id', 'dp_id');
    }
    public function collaborater(){
        return $this->belongsTo(User::class,'dpc_collaborater_id','u_id');
    }

    public function invitedByUser(){
        return $this->belongsTo(User::class,'u_id','u_id');
    }
}
