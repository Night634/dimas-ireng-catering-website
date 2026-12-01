<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $fillable = [
        'author_name',
        'event_context',
        'rating',
        'quote',
        'is_visible',
    ];
}