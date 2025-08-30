<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GocNewsletter extends Model
{
    use HasFactory;
    protected $table = 'goc_subscription_newsletter';
    protected $primaryKey = "news_scriber_id";
    protected $guarded = [];
    public $timestamps = false;
}
