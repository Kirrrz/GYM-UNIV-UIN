<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LostFoundReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'reporter_name',
        'nim',
        'report_type',
        'item_name',
        'last_location',
        'description',
        'status',
        'priority',
        'reported_at',
    ];

    protected $casts = [
        'reported_at' => 'datetime',
    ];
}
