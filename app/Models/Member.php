<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Member extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'member_code',
        'name',
        'nim',
        'status',
        'phone',
        'email',
        'gender',
        'birth_date',
        'address',
        'package',
        'registration_type',
        'duration',
        'payment_method',
        'payment_status',
        'paid_at',
        'payment_proof',
        'admin_note',
        'price',
        'joined_at',
        'expires_at',
        'is_active',
        'notes',
    ];

    protected $casts = [
        'joined_at' => 'date',
        'expires_at' => 'date',
        'birth_date' => 'date',
        'paid_at' => 'date',
        'is_active' => 'boolean',
        'price' => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function priceFor(string $package, string $registrationType, ?string $duration = null): int
    {
        $base = match ($package . ':' . $registrationType) {
            'harian:baru' => 25000,
            'harian:renewal' => 10000,
            'bulanan:baru' => 70000,
            'bulanan:renewal' => 50000,
            default => 0,
        };

        if ($package === 'harian' || ! $duration) {
            return $base;
        }

        $months = match ($duration) {
            '3 bulan' => 3,
            '6 bulan' => 6,
            default => 1,
        };

        if ($months === 1) {
            return $base;
        }

        // Bulan pertama mengikuti baru/renewal, bulan berikutnya dihitung tarif renewal (50.000/bulan)
        return $base + (($months - 1) * 50000);
    }

    public static function expiresAtFrom($joinedAt, ?string $duration = '1 bulan'): Carbon
    {
        $date = Carbon::parse($joinedAt);

        return match ($duration) {
            '1 hari' => $date->copy()->addDay(),
            '3 bulan' => $date->copy()->addMonths(3),
            '6 bulan' => $date->copy()->addMonths(6),
            default => $date->copy()->addMonth(),
        };
    }

    public function proofImageUrl(): ?string
    {
        if (! $this->payment_proof || ! str_starts_with($this->payment_proof, 'payment-proofs/')) {
            return null;
        }

        return Storage::disk('public')->exists($this->payment_proof)
            ? asset('storage/' . $this->payment_proof)
            : null;
    }
}
