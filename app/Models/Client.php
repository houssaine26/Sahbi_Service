<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
        'company',
    ];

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
