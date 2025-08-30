<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GocHealthRecords extends Model
{
    use HasFactory;
    protected $table = 'goc_health_records';
    protected $primaryKey = "hr_id";
    protected $guarded = [];
    public $timestamps = false;


    public function userRecord()
    {
        return $this->belongsTo(User::class, 'hr_for', 'u_id');
    }

    public function dependantRecord()
    {
        return $this->belongsTo(GocDependants::class, 'hr_for', 'dependant_id');
    }
    public function uploadedUser()
    {
        return $this->belongsTo(User::class, 'u_id', 'u_id');
    }

    public function collaboraters()
    {
        return $this->hasMany(GocHealthRecordCollaborater::class, 'hrc_hr_id', 'hr_id');
    }

    public function acceptedCollaboraters()
    {
        return $this->hasMany(GocHealthRecordCollaborater::class, 'hrc_hr_id', 'hr_id')
            ->where('hrc_is_accepted', true);
    }
}
