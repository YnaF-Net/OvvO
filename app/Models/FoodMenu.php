<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class FoodMenu extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'menu_name',
        'price',
    ];

    protected $casts = [
        'price' => 'decimal:2',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(FoodCategory::class, 'category_id');
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(FoodOrderItem::class, 'menu_id');
    }
}
