<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class LaundryService extends Model
{
    use HasFactory;

    protected $fillable = [
        'service_name',
        'price',
    ];

    protected $casts = [
        'price' => 'decimal:2',
    ];

    public function requestItems(): HasMany
    {
        return $this->hasMany(LaundryRequestItem::class, 'service_id');
    }
}
