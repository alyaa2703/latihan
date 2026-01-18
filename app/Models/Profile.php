<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    protected $fillable = [
        'user_id',
        'bio',
        'title',
        'location',
        'phone',
        'website',
        'about',
        'profile_image'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
