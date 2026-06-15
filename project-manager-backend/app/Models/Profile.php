<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'bio',
        'location',
        'profile_picture',
        'hourly_rate',
    ];

    
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
