<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    protected $fillable = [
        'title',
        'excerpt',
        'content',
        'date',
        'author',
        'is_published'
    ];

    protected $casts = [
        'date' => 'date',
        'is_published' => 'boolean'
    ];
}
