<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GocMedication extends Model
{
    use HasFactory;
    protected $table = 'goc_medication';
    protected $primaryKey = "md_id";
    protected $guarded = [];
    public $timestamps = false;


    public function userMedication()
    {
        return $this->belongsTo(User::class, 'md_for', 'u_id');
    }

    public function dependantMedication()
    {
        return $this->belongsTo(GocDependants::class, 'md_for', 'dependant_id');
    }
    public function uploadedUser()
    {
        return $this->belongsTo(User::class, 'u_id', 'u_id');
    }

    public function collaboraters()
    {
        return $this->hasMany(GocMedicationCollaborater::class, 'mdc_md_id', 'md_id');
    }

    public function acceptedCollaboraters()
    {
        return $this->hasMany(GocMedicationCollaborater::class, 'mdc_md_id', 'md_id')
            ->where('mdc_is_accepted', true);
    }
}
