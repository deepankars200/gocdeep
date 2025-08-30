<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GocWhatsapp extends Model
{
    use HasFactory;
    protected $table = 'goc_subscription_whatapp';
    protected $primaryKey = "wa_scriber_id";
    protected $guarded = [];
    public $timestamps = false;
}
