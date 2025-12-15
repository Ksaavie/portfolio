<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'tagline',
        'description',
        'stack',
        'github_url',
        'live_url',
        'sort_order',
        'is_published',
    ];

    protected $casts = [
        'stack' => 'array',
        'is_published' => 'boolean',
    ];
}


