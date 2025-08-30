<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GocDependantsEmergencyContacts extends Model
{
    use HasFactory;
    protected $table = 'goc_dependants_emergency_contacts';
    protected $primaryKey = "dec_id";
    protected $guarded = [];
    public $timestamps = false;
}
