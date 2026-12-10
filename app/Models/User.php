<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasFactory;

    public function news(): HasMany
    {
        return $this->hasMany(News::class, 'author_id');
    }
    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class, 'user_id');
    }
}

