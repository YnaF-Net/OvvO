<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class LaundryRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'reservation_id',
        'request_date',
        'status',
    ];

    protected $casts = [
        'request_date' => 'datetime',
    ];

    public function reservation(): BelongsTo
    {
        return $this->belongsTo(Reservation::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(LaundryRequestItem::class, 'laundry_request_id');
    }

    public function invoice(): HasOne
    {
        return $this->hasOne(Invoice::class, 'laundry_request_id');
    }
}
