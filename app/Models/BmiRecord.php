<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BmiRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'age',
        'gender',
        'height',
        'weight',
        'target_weight',
        'activity',
        'bmi',
        'category',
    ];

    protected $casts = [
        'bmi' => 'float',
        'height' => 'float',
        'weight' => 'float',
        'target_weight' => 'float',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
