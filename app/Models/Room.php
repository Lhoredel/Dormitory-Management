<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Room extends Model
{
    protected $fillable = ['room_number', 'building', 'floor', 'capacity', 'monthly_rate', 'status', 'description'];

    protected function casts(): array
    {
        return ['monthly_rate' => 'decimal:2'];
    }

    public function beds(): HasMany
    {
        return $this->hasMany(Bed::class);
    }

    public function maintenances(): HasMany
    {
        return $this->hasMany(Maintenance::class);
    }
}
