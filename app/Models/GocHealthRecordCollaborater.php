<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GocHealthRecordCollaborater extends Model
{
    use HasFactory;

    protected $table = 'goc_health_record_collaborater';
    protected $primaryKey = "hrc_id";
    protected $guarded = [];
    public $timestamps = false;

    public function healthRecord(){
        return $this->belongsTo(GocHealthRecords::class, 'hrc_hr_id', 'hr_id');
    }
    public function collaborater(){
        return $this->belongsTo(User::class,'hrc_collaborater_id','u_id');
    }

    public function invitedByUser(){
        return $this->belongsTo(User::class,'u_id','u_id');
    }
}
