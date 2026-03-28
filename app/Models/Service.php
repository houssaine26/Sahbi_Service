<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    /**
     * Valid service statuses. Single source of truth — mirrors config/sa7bi.php.
     */
    public const STATUSES = ['pending', 'ongoing', 'completed', 'cancelled'];

    protected $fillable = [
        'title',
        'description',
        'client_id',
        'prestataire_id',
        'start_date',
        'end_date',
        'status',
        'amount',
        'image_path',
        'rating',
        'review',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date'   => 'date',
        'amount'     => 'decimal:2',
    ];

    // ──────────── Relationships ────────────

    public function client(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function prestataire(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Prestataire::class);
    }

    public function messages(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Message::class);
    }

    // ──────────── Helpers ────────────

    /**
     * Human-readable French label for the current status.
     */
    public function statusLabel(): string
    {
        return config('sa7bi.service_statuses')[$this->status] ?? ucfirst($this->status);
    }

    /**
     * CSS badge class for the current status.
     */
    public function getStatusBadgeClassAttribute(): string
    {
        return match($this->status) {
            'pending'   => 'status-pending',
            'ongoing'   => 'status-ongoing',
            'completed' => 'status-completed',
            'cancelled' => 'status-cancelled',
            default     => 'status-pending',
        };
    }

    /**
     * Number of days between start and end date (if set).
     */
    public function getDurationDaysAttribute(): ?int
    {
        return $this->end_date
            ? $this->start_date->diffInDays($this->end_date)
            : null;
    }
}
