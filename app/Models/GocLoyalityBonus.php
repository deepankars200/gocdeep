<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GocLoyalityBonus extends Model
{
    use HasFactory;

    protected $table = 'goc_loyality_bonus'; // Table name

    protected $primaryKey = 'loyality_id'; // Primary key

    public $timestamps = true; // Enable timestamps

    protected $fillable = [
        'user_id',
        'role_id',
        'module_id',
        'loyality_points',
    ];

    // Define relationships (if needed)
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'u_id');
    }
}
