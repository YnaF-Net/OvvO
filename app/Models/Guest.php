<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Guest extends Model
{
    use HasFactory;

    protected $fillable = [
        'identity_number',
        'full_name',
        'gender',
        'phone',
        'email',
        'address',
        'profession',
        'company',
        'nationality',
        'birth_date',
        'member_card_no',
    ];

    protected $casts = [
        'birth_date' => 'date',
    ];

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }
}
