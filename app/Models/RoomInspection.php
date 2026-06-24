<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class RoomInspection extends Model
{
    use HasFactory;

    protected $fillable = [
        'reservation_id',
        'inspector_id',
        'inspection_date',
        'room_condition',
        'missing_items',
        'damages',
        'extra_charge',
        'notes',
        'status',
    ];

    protected $casts = [
        'inspection_date' => 'datetime',
        'extra_charge' => 'decimal:2',
    ];

    public function reservation(): BelongsTo
    {
        return $this->belongsTo(Reservation::class);
    }

    public function inspector(): BelongsTo
    {
        return $this->belongsTo(User::class, 'inspector_id');
    }
}
