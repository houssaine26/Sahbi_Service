<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'service_post_id',
        'client_id',
        'prestataire_id',
        'start_date',
        'end_date',
        'status',
        'amount',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date'   => 'date',
        'amount'     => 'decimal:2',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function servicePost()
    {
        return $this->belongsTo(ServicePost::class);
    }

    public function prestataire()
    {
        return $this->belongsTo(Prestataire::class);
    }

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

    public function getDurationDaysAttribute(): ?int
    {
        if ($this->end_date) {
            return $this->start_date->diffInDays($this->end_date);
        }
        return null;
    }
}
