<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Foundation\Auth\User as Authenticatable;

#[Hidden(['password'])]
class Utilisateur extends Authenticatable
{
    protected $fillable = ['name', 'email', 'password', 'two_factor_code', 'two_factor_expires_at'];

    protected function casts(): array
    {
        return [
            'two_factor_expires_at' => 'datetime',
        ];
    }
}
