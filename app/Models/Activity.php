<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    protected $fillable = [
        'title',
        'excerpt',
        'content',
        'image_path',
        'date',
        'location',
        'category',
        'is_published'
    ];

    protected $casts = [
        'date' => 'date',
        'is_published' => 'boolean'
    ];
}
