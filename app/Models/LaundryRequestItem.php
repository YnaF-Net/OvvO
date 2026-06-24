<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class LaundryRequestItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'laundry_request_id',
        'service_id',
        'qty',
        'price',
    ];

    protected $casts = [
        'qty' => 'integer',
        'price' => 'decimal:2',
    ];

    public function laundryRequest(): BelongsTo
    {
        return $this->belongsTo(LaundryRequest::class, 'laundry_request_id');
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(LaundryService::class, 'service_id');
    }
}
