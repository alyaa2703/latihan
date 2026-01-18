<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'title',
        'description',
        'image',
        'url',
        'github_url',
        'category',
        'completed_at'
    ];

    protected $casts = [
        'completed_at' => 'datetime'
    ];
}
