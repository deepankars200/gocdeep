<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GocDependants extends Model
{
    use HasFactory;
    protected $table = 'goc_dependants';
    protected $primaryKey = "dependant_id";
    protected $guarded = [];
    public $timestamps = false;

    public function emergency_contacts()
    {
        return $this->hasMany(GocDependantsEmergencyContacts::class, 'dec_dependant_id', 'dependant_id');
    }
    public function govt_ids()
    {
        return $this->hasMany(GocDependantsGovtId::class, 'dgi_dependant_id', 'dependant_id');
    }
    public function special_challenges()
    {
        return $this->hasMany(GocDependantsSpecialChallenges::class, 'dsc_dependant_id', 'dependant_id');
    }
    public function allergies()
    {
        return $this->hasMany(GocDependantAllergyDetails::class, 'dad_dependant_id', 'dependant_id');
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'u_id', 'u_id');
    }
}
