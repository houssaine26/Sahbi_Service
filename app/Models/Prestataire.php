<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prestataire extends Model
{
    use HasFactory;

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

    public function services()
    {
        return $this->hasMany(Service::class);
    }

    public function getCompletedServicesCountAttribute(): int
    {
        return $this->services()->where('status', 'completed')->count();
    }

    public function getAvailabilityBadgeAttribute(): string
    {
        return match($this->availability) {
            'available'   => 'badge-available',
            'busy'        => 'badge-busy',
            'unavailable' => 'badge-unavailable',
            default       => 'badge-available',
        };
    }
}
