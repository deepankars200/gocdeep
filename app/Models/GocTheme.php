<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GocTheme extends Model
{
    use HasFactory;
    protected $table = 'goc_events_theme';
    protected $primaryKey = "theme_id";
    protected $guarded = [];
    public $timestamps = false;
}
