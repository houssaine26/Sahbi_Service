<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prestataire extends Model
{
    use HasFactory;

    /**
     * Valid availability values. Single source of truth — mirrors config/sa7bi.php.
     */
    public const AVAILABILITIES = ['available', 'busy', 'unavailable'];

    protected $fillable = [
        'name',
        'email',
        'phone',
        'specialty',
        'hourly_rate',
        'availability',
    ];

    protected $casts = [
        'hourly_rate' => 'decimal:2',
    ];

    // ──────────── Relationships ────────────

    public function services(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Service::class);
    }

    // ──────────── Helpers ────────────

    /**
     * Human-readable French label for current availability.
     */
    public function availabilityLabel(): string
    {
        return config('sa7bi.prestataire_availabilities')[$this->availability] ?? ucfirst($this->availability);
    }

    /**
     * CSS badge class for current availability.
     */
    public function getAvailabilityBadgeAttribute(): string
    {
        return match($this->availability) {
            'available'   => 'badge-available',
            'busy'        => 'badge-busy',
            'unavailable' => 'badge-unavailable',
            default       => 'badge-available',
        };
    }

    /**
     * Count of completed services for this prestataire.
     */
    public function getCompletedServicesCountAttribute(): int
    {
        return $this->services()->where('status', 'completed')->count();
    }

    public function getAverageRatingAttribute(): float|int
    {
        return $this->services()->whereNotNull('rating')->avg('rating') ?: 0;
    }

    public function getReviewCountAttribute(): int
    {
        return $this->services()->whereNotNull('rating')->count();
    }
}
