<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'phone',
        'address',
        'company',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function services()
    {
        return $this->hasMany(Service::class);
    }

    public function getActiveServicesCountAttribute(): int
    {
        return $this->services()->where('status', 'ongoing')->count();
    }

    public function getTotalRevenueAttribute(): float
    {
        return $this->services()->where('status', 'completed')->sum('amount');
    }
}
