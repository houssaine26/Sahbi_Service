<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServicePost extends Model
{
    protected $fillable = [
        'user_id',
        'type',
        'title',
        'description',
        'price',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function contracts()
    {
        return $this->hasMany(Service::class);
    }
}
