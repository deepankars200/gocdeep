<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GocMedicationCollaborater extends Model
{
    use HasFactory;

    protected $table = 'goc_medication_collaborater';
    protected $primaryKey = "mdc_id";
    protected $guarded = [];
    public $timestamps = false;

    public function Medication(){
        return $this->belongsTo(GocMedication::class, 'mdc_md_id', 'md_id');
    }
    public function collaborater(){
        return $this->belongsTo(User::class,'mdc_collaborater_id','u_id');
    }

    public function invitedByUser(){
        return $this->belongsTo(User::class,'u_id','u_id');
    }
}
