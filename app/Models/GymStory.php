<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GymStory extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_name',
        'nim',
        'title',
        'quote',
        'youtube_url',
        'is_published',
    ];

    protected $casts = [
        'is_published' => 'boolean',
    ];
}
