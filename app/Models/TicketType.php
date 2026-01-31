<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TicketType extends Model
{
    protected $fillable = [
        'event_id',
        'name',
        'price',
        'capacity',
        'description',
        'available_quantity',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'capacity' => 'integer',
        'available_quantity' => 'integer',
    ];

    // Relasi dengan Event
    public function event()
    {
        return $this->belongsTo(Event::class);
    }
}
