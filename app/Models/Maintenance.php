<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Maintenance extends Model
{
    protected $fillable = ['room_id', 'title', 'description', 'priority', 'status', 'reported_at', 'completed_at', 'cost', 'assigned_to'];

    protected function casts(): array
    {
        return ['reported_at' => 'date', 'completed_at' => 'date', 'cost' => 'decimal:2'];
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }
}
